<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Read-only learning insights built from canonical exam answers and existing
 * curriculum/study-plan records. This service deliberately does not mutate
 * mastery profiles or the legacy performance API.
 */
class StudentLearningInsightsService
{
    private const TIMEZONE = 'Africa/Addis_Ababa';
    private const MIN_SAMPLE = 10;
    private const BLOOM_ORDER = ['remember', 'understand', 'apply', 'analyze', 'evaluate', 'create'];
    private const DIFFICULTY_ORDER = ['easy', 'medium', 'hard'];

    /**
     * Build the evidence subset required by the adaptive study planner.
     * This intentionally skips peer comparisons, empirical cohort difficulty,
     * reports and other expensive dashboard-only calculations.
     */
    public function getStudyPlanAdaptiveEvidence(int $studentId, int $studyPlanId): array
    {
        $plan = DB::table('study_plans')
            ->where('id', $studyPlanId)
            ->where('student_id', $studentId)
            ->where('status', 'active')
            ->first(['id', 'department_id']);

        if (! $plan) {
            return [
                'available' => false,
                'reason' => 'The requested active study plan was not found.',
                'study_plan' => ['plan_reorder' => []],
            ];
        }

        $departmentId = $plan->department_id ? (int) $plan->department_id : null;
        $questions = $this->publishedQuestions($departmentId);
        $events = $this->gradedAnswerEvents($studentId);
        $questionById = $questions->keyBy('id');
        $events = $events->filter(fn ($event) => $questionById->has((int) $event->question_id))->values();
        $latestByQuestion = $events->groupBy('question_id')->map(fn ($rows) => $rows->sortBy([
            ['event_at', 'desc'],
            ['id', 'desc'],
            ['source_order', 'desc'],
        ])->first());

        $labels = $this->curriculumLabels();
        $learningGaps = app(LearningGapEngine::class)->build($events, $questions, $labels);
        $groups = $this->buildCurriculumGroups($questions, $latestByQuestion, $labels);
        $blueprint = $this->blueprintWeights($departmentId, $labels['course']);
        $readiness = $this->buildReadiness($blueprint, $groups['course']);
        $planInsights = $this->buildStudyPlanInsights(
            $studentId,
            [],
            $groups,
            $readiness,
            $studyPlanId
        );

        return [
            'available' => true,
            'data_quality' => [
                'graded_answer_events' => $events->count(),
                'distinct_questions_attempted' => $latestByQuestion->count(),
                'published_questions_available' => $questions->count(),
                'scope_department_id' => $departmentId,
                'scope' => $departmentId ? 'study_plan_department' : 'all_departments_no_plan_department',
                'study_quiz_data_included' => true,
            ],
            'mastery' => [
                'by_course' => $groups['course'],
                'by_chapter' => $groups['chapter'],
                'by_topic' => $groups['topic'],
                'by_subtopic' => $groups['subtopic'],
                'weakest_topics' => $groups['weakest_topics'],
                'hidden_weak_subtopics' => $groups['hidden_weak_subtopics'],
            ],
            'bloom' => $this->buildBloomInsights($latestByQuestion, $labels),
            'readiness' => $readiness,
            'learning_gaps' => $learningGaps,
            'study_plan' => $planInsights,
            'next_actions' => $this->buildNextActions($groups, $readiness),
        ];
    }

    public function getInsights(int $studentId): array
    {
        $studentProfile = DB::table('users')->where('id', $studentId)->first(['department_id', 'university_id']);
        $departmentId = $studentProfile->department_id ?? null;
        $universityId = $studentProfile->university_id ?? null;
        $questions = $this->publishedQuestions($departmentId ? (int) $departmentId : null);
        $events = $this->gradedAnswerEvents($studentId);
        $questionById = $questions->keyBy('id');
        $events = $events->filter(fn ($event) => $questionById->has((int) $event->question_id))->values();

        $eventsByQuestion = $events->groupBy('question_id');
        $latestByQuestion = $eventsByQuestion->map(fn ($rows) => $rows->sortBy([
            ['event_at', 'desc'],
            ['id', 'desc'],
            ['source_order', 'desc'],
        ])->first());

        $labels = $this->curriculumLabels();
        $learningGaps = app(LearningGapEngine::class)->build($events, $questions, $labels);
        $groups = $this->buildCurriculumGroups($questions, $latestByQuestion, $labels);
        $bloom = $this->buildBloomInsights($latestByQuestion, $labels);
        $difficulty = $this->buildDifficultyInsights($latestByQuestion);
        $cohortQuestionInsights = $this->buildEmpiricalDifficultyInsights($questions, $departmentId ? (int) $departmentId : null);
        $difficulty['empirical_student_accuracy'] = $cohortQuestionInsights['empirical_student_accuracy'];
        $mistakes = $this->buildMistakeInsights($events, $eventsByQuestion, $labels);
        $progress = $this->buildProgressInsights($events, $eventsByQuestion, $latestByQuestion, $labels);
        $revision = $this->buildRevisionInsights($eventsByQuestion, $labels);
        $mockExams = $this->buildMockExamInsights($studentId, $departmentId ? (int) $departmentId : null, $labels);
        $comparisons = $this->buildPeerComparisons($studentId, $departmentId ? (int) $departmentId : null, $universityId ? (int) $universityId : null, $questions, $labels);
        $comparisons['hard_for_everyone'] = $cohortQuestionInsights['hard_for_everyone'];
        $habitsAndTime = $this->buildHabitsAndTime($studentId, $events, $labels);
        $blueprint = $this->blueprintWeights($departmentId ? (int) $departmentId : null, $labels['course']);
        $readiness = $this->buildReadiness($blueprint, $groups['course']);
        $plan = $this->buildStudyPlanInsights($studentId, $habitsAndTime['active_dates'], $groups, $readiness);

        $taggedQuestionCount = $questions->filter(fn ($q) => $q->course_id || $q->chapter_id || $q->topic_id || $q->sub_topic_id)->count();
        $timedEventCount = $events->filter(fn ($event) => (int) ($event->time_taken_seconds ?? 0) > 0)->count();

        return [
            'calculated_at' => Carbon::now(self::TIMEZONE)->toIso8601String(),
            'timezone' => self::TIMEZONE,
            'period' => 'all_time_for_mastery; rolling_90_days_for_activity',
            'data_quality' => [
                'graded_answer_events' => $events->count(),
                'distinct_questions_attempted' => $latestByQuestion->count(),
                'published_questions_available' => $questions->count(),
                'curriculum_tag_coverage_percentage' => $questions->count() > 0
                    ? round(($taggedQuestionCount / $questions->count()) * 100, 1) : null,
                'timing_coverage_percentage' => $events->count() > 0
                    ? round(($timedEventCount / $events->count()) * 100, 1) : null,
                'scope_department_id' => $departmentId ? (int) $departmentId : null,
                'scope' => $departmentId ? 'student_department' : 'all_departments_no_department_profile',
                'study_quiz_data_included' => true,
                'standalone_quiz_data_included' => false,
                'suppressed_metrics' => array_filter([
                    'peer_comparisons' => $comparisons['status'] === 'available' ? null : ($comparisons['reason'] ?? 'Fewer than 20 eligible students are available for comparison.'),
                    'blueprint_weighted_readiness' => $readiness['status'] === 'available' ? null : ($readiness['reason'] ?? 'Blueprint weights are unavailable.'),
                ]),
            ],
            'mastery' => [
                'by_course' => $groups['course'],
                'by_chapter' => $groups['chapter'],
                'by_topic' => $groups['topic'],
                'by_subtopic' => $groups['subtopic'],
                'strongest_topics' => $groups['strongest_topics'],
                'weakest_topics' => $groups['weakest_topics'],
                'mastered_topics' => $groups['mastered_topics'],
                'near_mastery_topics' => $groups['near_mastery_topics'],
                'hidden_weak_subtopics' => $groups['hidden_weak_subtopics'],
            ],
            'coverage' => [
                'question_bank' => $this->coverage(count($latestByQuestion), $questions->count()),
                'by_course' => $groups['course_coverage'],
                'by_chapter' => $groups['chapter_coverage'],
                'untouched_topics' => $groups['untouched_topics'],
                'untouched_subtopics' => $groups['untouched_subtopics'],
            ],
            'bloom' => $bloom,
            'difficulty' => $difficulty,
            'mistakes' => $mistakes,
            'progress' => $progress,
            'revision' => $revision,
            'mock_exams' => $mockExams,
            'comparisons' => $comparisons,
            'readiness' => $readiness,
            'study_plan' => $plan,
            'learning_gaps' => $learningGaps,
            'habits' => [
                'current_streak_days' => $habitsAndTime['current_streak_days'],
                'active_days_last_7_days' => $habitsAndTime['active_days_last_7_days'],
                'active_days_last_30_days' => $habitsAndTime['active_days_last_30_days'],
            ],
            'time' => $habitsAndTime['time'],
            'next_actions' => $this->buildNextActions($groups, $readiness),
        ];
    }

    /** An older column that current migrations no longer create. */
    private function oldDifficultyColumn(string $prefix): string
    {
        return (Schema::hasColumn('questions', 'difficulty_level') ? "{$prefix}difficulty_level" : 'NULL').' as difficulty_level';
    }

    private function publishedQuestionIdsQuery(?int $departmentId = null)
    {
        $query = DB::table('questions')
            ->where('approved', true)
            ->select('id');

        if ($departmentId) {
            // Current migrations link courses only through course_department.
            $courseIds = Schema::hasColumn('courses', 'department_id')
                ? DB::table('courses')->where('department_id', $departmentId)->select('id')
                : DB::table('courses')->whereRaw('1 = 0')->select('id');
            $pivotCourseIds = DB::table('course_department')
                ->where('department_id', $departmentId)
                ->select('course_id');
            $mappedQuestionIds = DB::table('question_curriculum_mappings')
                ->where('department_id', $departmentId)
                ->where('status', 'approved')
                ->where('role', 'primary')
                ->select('question_id');

            $query->where(function ($scope) use ($courseIds, $pivotCourseIds, $mappedQuestionIds) {
                $scope->whereIn('course_id', $courseIds)
                    ->orWhereIn('course_id', $pivotCourseIds)
                    ->orWhereIn('id', $mappedQuestionIds);
            });
        }

        return $query;
    }

    private function publishedQuestions(?int $departmentId = null)
    {
        return DB::table('questions')
            ->whereIn('id', $this->publishedQuestionIdsQuery($departmentId))
            ->whereNull('deleted_at')
            ->where(function ($query) {
                $query->whereNull('question_type')
                    ->orWhereNotIn('question_type', ['image', 'view_only', 'view-only']);
            })
            ->where(function ($query) {
                $query->whereNull('visualization_type')
                    ->orWhereNotIn('visualization_type', ['view_only', 'view-only']);
            })
            ->select([
                'id', 'course_id', 'chapter_id', 'topic_id', 'sub_topic_id',
                'bloom_level', 'difficulty', DB::raw($this->oldDifficultyColumn('')),
            ])
            ->get();
    }

    private function gradedAnswerEvents(int $studentId)
    {
        $examEventsQuery = DB::table('student_answers as sa')
            ->join('exam_attempts as ea', 'ea.id', '=', 'sa.attempt_id')
            ->join('questions as q', 'q.id', '=', 'sa.question_id')
            ->where('ea.user_id', $studentId)
            ->whereNotNull('sa.is_correct')
            ->whereNull('sa.deleted_at')
            ->whereNull('ea.deleted_at')
            ->where('q.approved', true)
            ->whereNull('q.deleted_at')
            ->where(function ($answer) {
                $answer->whereNotNull('sa.selected_option_id')
                    ->orWhere('sa.selected_option', '!=', '')
                    ->orWhere('sa.answer_text', '!=', '');
            })
            ->where(function ($question) {
                $question->whereNull('q.question_type')
                    ->orWhereNotIn('q.question_type', ['image', 'view_only', 'view-only']);
            })
            ->where(function ($question) {
                $question->whereNull('q.visualization_type')
                    ->orWhereNotIn('q.visualization_type', ['view_only', 'view-only']);
            });

        // Prefer the curriculum and question revision captured when the exam
        // question was presented. Current question tags can change later and
        // must not silently rewrite a student's historical learning evidence.
        $hasAttemptSnapshots = Schema::hasTable('exam_attempt_question_snapshots');
        if ($hasAttemptSnapshots) {
            $examEventsQuery->leftJoin('exam_attempt_question_snapshots as eaqs', function ($join) {
                $join->on('eaqs.attempt_id', '=', 'sa.attempt_id')
                    ->on('eaqs.question_id', '=', 'sa.question_id');
            });
        }

        $examEvents = $examEventsQuery->select([
                'sa.id',
                DB::raw($hasAttemptSnapshots
                    ? 'COALESCE(eaqs.question_revision_id, sa.question_revision_id) as question_revision_id'
                    : 'sa.question_revision_id as question_revision_id'),
                DB::raw('0 as source_order'),
                'sa.question_id',
                'sa.is_correct',
                'sa.time_taken_seconds',
                'sa.answer_change_count',
                'sa.initial_selected_option_id',
                'sa.selected_option_id',
                'sa.first_answered_at',
                'sa.answered_at',
                'ea.start_time',
                'ea.created_at as attempt_created_at',
                DB::raw($hasAttemptSnapshots ? 'COALESCE(eaqs.course_id, q.course_id) as course_id' : 'q.course_id as course_id'),
                DB::raw($hasAttemptSnapshots ? 'COALESCE(eaqs.chapter_id, q.chapter_id) as chapter_id' : 'q.chapter_id as chapter_id'),
                DB::raw($hasAttemptSnapshots ? 'COALESCE(eaqs.topic_id, q.topic_id) as topic_id' : 'q.topic_id as topic_id'),
                DB::raw($hasAttemptSnapshots ? 'COALESCE(eaqs.sub_topic_id, q.sub_topic_id) as sub_topic_id' : 'q.sub_topic_id as sub_topic_id'),
                DB::raw($hasAttemptSnapshots ? 'COALESCE(eaqs.bloom_level, q.bloom_level) as bloom_level' : 'q.bloom_level as bloom_level'),
                DB::raw($hasAttemptSnapshots ? 'COALESCE(eaqs.difficulty, q.difficulty) as difficulty' : 'q.difficulty as difficulty'),
                DB::raw($this->oldDifficultyColumn('q.')),
                DB::raw('COALESCE(sa.answered_at, sa.first_answered_at, ea.start_time, ea.created_at) as event_at'),
            ])
            ->orderBy('event_at')
            ->orderBy('sa.id')
            ->get();

        $studyQuizEvents = DB::table('study_quiz_answers as sqa')
            ->join('study_quizzes as sq', 'sq.id', '=', 'sqa.study_quiz_id')
            ->join('questions as q', 'q.id', '=', 'sqa.question_id')
            ->where('sq.student_id', $studentId)
            ->where('sq.status', 'completed')
            ->whereNotNull('sqa.is_correct')
            ->whereNotNull('sqa.selected_option_id')
            ->where('q.approved', true)
            ->whereNull('q.deleted_at')
            ->where(function ($question) {
                $question->whereNull('q.question_type')
                    ->orWhereNotIn('q.question_type', ['image', 'view_only', 'view-only']);
            })
            ->where(function ($question) {
                $question->whereNull('q.visualization_type')
                    ->orWhereNotIn('q.visualization_type', ['view_only', 'view-only']);
            })
            ->select([
                'sqa.id', DB::raw('NULL as question_revision_id'), DB::raw('1 as source_order'), 'sqa.question_id', 'sqa.is_correct',
                DB::raw('NULL as time_taken_seconds'),
                DB::raw('0 as answer_change_count'),
                DB::raw('NULL as initial_selected_option_id'),
                DB::raw('NULL as selected_option_id'),
                DB::raw('sqa.created_at as first_answered_at'),
                DB::raw('sqa.created_at as answered_at'),
                DB::raw('NULL as start_time'),
                DB::raw('sqa.created_at as attempt_created_at'),
                'q.course_id', 'q.chapter_id', 'q.topic_id', 'q.sub_topic_id',
                'q.bloom_level', 'q.difficulty', DB::raw($this->oldDifficultyColumn('q.')),
                DB::raw('sqa.created_at as event_at'),
            ])
            ->get();

        return $examEvents->concat($studyQuizEvents)
            ->sortBy([['event_at', 'asc'], ['id', 'asc'], ['source_order', 'asc']])
            ->values();
    }

    private function curriculumLabels(): array
    {
        return [
            'course' => DB::table('courses')->pluck('name', 'id')->all(),
            'chapter' => DB::table('chapters')->pluck('name', 'id')->all(),
            'topic' => DB::table('topics')->pluck('topic_name', 'id')->all(),
            'subtopic' => DB::table('sub_topics')->pluck('name', 'id')->all(),
        ];
    }

    private function buildCurriculumGroups($questions, $latestByQuestion, array $labels): array
    {
        $dimensions = [
            'course' => ['id' => 'course_id', 'parent' => null],
            'chapter' => ['id' => 'chapter_id', 'parent' => null],
            'topic' => ['id' => 'topic_id', 'parent' => null],
            'subtopic' => ['id' => 'sub_topic_id', 'parent' => 'topic_id'],
        ];
        $groups = [];

        foreach ($dimensions as $dimension => $config) {
            $groups[$dimension] = [];
            foreach ($questions as $question) {
                $id = $question->{$config['id']};
                if (!$id) {
                    continue;
                }
                $key = (int) $id;
                if (!isset($groups[$dimension][$key])) {
                    $groups[$dimension][$key] = [
                        'id' => $key,
                        'name' => $labels[$dimension][$key] ?? 'Unnamed',
                        'available_questions' => 0,
                        'attempted_questions' => 0,
                        'correct_latest' => 0,
                    ];
                    if ($config['parent']) {
                        $groups[$dimension][$key]['topic_id'] = $question->{$config['parent']} ? (int) $question->{$config['parent']} : null;
                    }
                }
                $groups[$dimension][$key]['available_questions']++;
                $latest = $latestByQuestion->get((int) $question->id);
                if ($latest) {
                    $groups[$dimension][$key]['attempted_questions']++;
                    if ((bool) $latest->is_correct) {
                        $groups[$dimension][$key]['correct_latest']++;
                    }
                }
            }

            foreach ($groups[$dimension] as &$group) {
                $attempted = $group['attempted_questions'];
                $group['accuracy_percentage'] = $attempted > 0 ? round(($group['correct_latest'] / $attempted) * 100, 1) : null;
                $group['coverage_percentage'] = $this->percentage($attempted, $group['available_questions']);
                $group['sample_status'] = $attempted >= self::MIN_SAMPLE ? 'sufficient_data' : 'insufficient_data';
                $group['mastery_status'] = $attempted < self::MIN_SAMPLE
                    ? 'insufficient_data'
                    : ($group['accuracy_percentage'] < 50 ? 'weak' : ($group['accuracy_percentage'] < 80 ? 'improving' : 'strong'));
            }
            unset($group);
            $groups[$dimension] = array_values($groups[$dimension]);
        }

        $topics = collect($groups['topic']);
        $subtopics = collect($groups['subtopic']);
        $eligibleTopics = $topics->filter(fn ($row) => $row['attempted_questions'] >= self::MIN_SAMPLE);
        $groups['strongest_topics'] = $eligibleTopics->sortBy([['accuracy_percentage', 'desc'], ['attempted_questions', 'desc']])->take(5)->values()->all();
        $groups['weakest_topics'] = $eligibleTopics->sortBy([['accuracy_percentage', 'asc'], ['attempted_questions', 'desc']])->take(5)->values()->all();
        $groups['mastered_topics'] = $eligibleTopics->filter(fn ($row) => $row['accuracy_percentage'] >= 80)->values()->all();
        $groups['near_mastery_topics'] = $eligibleTopics->filter(fn ($row) => $row['accuracy_percentage'] >= 70 && $row['accuracy_percentage'] < 80)->values()->all();

        $topicById = $topics->keyBy('id');
        $groups['hidden_weak_subtopics'] = $subtopics->filter(function ($subtopic) use ($topicById) {
            $parent = $topicById->get($subtopic['topic_id']);
            return $parent
                && $parent['attempted_questions'] >= self::MIN_SAMPLE
                && $parent['accuracy_percentage'] >= 70
                && $subtopic['attempted_questions'] >= self::MIN_SAMPLE
                && $subtopic['accuracy_percentage'] < 50;
        })->values()->all();

        $groups['course_coverage'] = $groups['course'];
        $groups['chapter_coverage'] = $groups['chapter'];
        $groups['untouched_topics'] = $topics->filter(fn ($row) => $row['attempted_questions'] === 0 && $row['available_questions'] > 0)->values()->all();
        $groups['untouched_subtopics'] = $subtopics->filter(fn ($row) => $row['attempted_questions'] === 0 && $row['available_questions'] > 0)->values()->all();

        return $groups;
    }

    private function buildBloomInsights($latestByQuestion, array $labels): array
    {
        $levels = [];
        $byCourse = [];
        $unclassified = 0;
        foreach ($latestByQuestion as $answer) {
            $level = $this->normalizeBloom($answer->bloom_level);
            if (!$level) {
                $unclassified++;
                continue;
            }
            $levels[$level] ??= ['level' => $level, 'attempted_questions' => 0, 'correct' => 0];
            $levels[$level]['attempted_questions']++;
            $levels[$level]['correct'] += (bool) $answer->is_correct ? 1 : 0;

            if ($answer->course_id) {
                $courseId = (int) $answer->course_id;
                $byCourse[$courseId] ??= [
                    'course_id' => $courseId,
                    'course_name' => $labels['course'][$courseId] ?? 'Unnamed',
                    'levels' => [],
                ];
                $byCourse[$courseId]['levels'][$level] ??= ['level' => $level, 'attempted_questions' => 0, 'correct' => 0];
                $byCourse[$courseId]['levels'][$level]['attempted_questions']++;
                $byCourse[$courseId]['levels'][$level]['correct'] += (bool) $answer->is_correct ? 1 : 0;
            }
        }

        foreach ($levels as &$row) {
            $row['accuracy_percentage'] = $this->percentage($row['correct'], $row['attempted_questions']);
            $row['sample_status'] = $row['attempted_questions'] >= self::MIN_SAMPLE ? 'sufficient_data' : 'insufficient_data';
        }
        unset($row);

        foreach ($byCourse as &$course) {
            foreach ($course['levels'] as &$row) {
                $row['accuracy_percentage'] = $this->percentage($row['correct'], $row['attempted_questions']);
                $row['sample_status'] = $row['attempted_questions'] >= self::MIN_SAMPLE ? 'sufficient_data' : 'insufficient_data';
            }
            unset($row);
            $course['levels'] = array_values($course['levels']);
        }
        unset($course);

        $ordered = collect($levels)->sortBy(fn ($row) => array_search($row['level'], self::BLOOM_ORDER, true))->values();
        $eligible = $ordered->filter(fn ($row) => $row['attempted_questions'] >= self::MIN_SAMPLE);
        $strongest = $eligible->sortByDesc('accuracy_percentage')->first();
        $weakest = $eligible->sortBy('accuracy_percentage')->first();
        $remember = $eligible->firstWhere('level', 'remember');
        $analyze = $eligible->firstWhere('level', 'analyze');
        $masteredLevels = $eligible->filter(fn ($row) => $row['accuracy_percentage'] >= 70);
        $highestMastered = $masteredLevels->last();
        $nextLevel = null;
        if ($highestMastered) {
            $index = array_search($highestMastered['level'], self::BLOOM_ORDER, true);
            $nextLevel = self::BLOOM_ORDER[$index + 1] ?? null;
        }

        return [
            'by_level' => $ordered->all(),
            'unclassified_questions' => $unclassified,
            'by_course' => collect($byCourse)->sortBy('course_name')->values()->all(),
            'strongest_level' => $strongest,
            'weakest_level' => $weakest,
            'memorizer_pattern' => $remember && $analyze && $remember['accuracy_percentage'] >= 80 && $analyze['accuracy_percentage'] < 50,
            'highest_level_mastered' => $highestMastered['level'] ?? null,
            'next_level_to_practice' => $nextLevel,
        ];
    }

    private function buildDifficultyInsights($latestByQuestion): array
    {
        $levels = [];
        $unclassified = 0;
        foreach ($latestByQuestion as $answer) {
            $level = $this->normalizeDifficulty($answer->difficulty ?: $answer->difficulty_level);
            if (!$level) {
                $unclassified++;
                continue;
            }
            $levels[$level] ??= ['level' => $level, 'attempted_questions' => 0, 'correct' => 0];
            $levels[$level]['attempted_questions']++;
            $levels[$level]['correct'] += (bool) $answer->is_correct ? 1 : 0;
        }
        foreach ($levels as &$row) {
            $row['accuracy_percentage'] = $this->percentage($row['correct'], $row['attempted_questions']);
            $row['sample_status'] = $row['attempted_questions'] >= self::MIN_SAMPLE ? 'sufficient_data' : 'insufficient_data';
        }
        unset($row);
        $ordered = collect($levels)->sortBy(fn ($row) => array_search($row['level'], self::DIFFICULTY_ORDER, true))->values();
        $eligible = $ordered->filter(fn ($row) => $row['attempted_questions'] >= self::MIN_SAMPLE);
        $comfort = $eligible->filter(fn ($row) => $row['accuracy_percentage'] >= 70)->last();
        $current = $eligible->last();
        $next = null;
        if ($current) {
            $index = array_search($current['level'], self::DIFFICULTY_ORDER, true);
            if ($current['accuracy_percentage'] >= 80) {
                $next = self::DIFFICULTY_ORDER[$index + 1] ?? null;
            } elseif ($current['accuracy_percentage'] < 50) {
                $next = self::DIFFICULTY_ORDER[max(0, $index - 1)] ?? $current['level'];
            } else {
                $next = $current['level'];
            }
        }

        return [
            'by_level' => $ordered->all(),
            'unclassified_questions' => $unclassified,
            'comfort_level' => $comfort['level'] ?? null,
            'recommended_next_difficulty' => $next,
        ];
    }

    private function buildEmpiricalDifficultyInsights($questions, ?int $departmentId): array
    {
        $empty = [
            'empirical_student_accuracy' => [
                'status' => 'no_available_questions',
                'minimum_students_per_question' => 5,
                'questions_with_sufficient_data' => 0,
                'questions_with_insufficient_data' => 0,
                'by_level' => [],
                'by_empirical_difficulty' => [],
                'sample_confidence_bands' => [],
                'method' => 'First graded answer per unique student and question across exam attempts and study quizzes; Bayesian smoothing with a neutral Beta(1,1) prior.',
            ],
            'hard_for_everyone' => [
                'status' => 'no_available_questions',
                'question_count' => 0,
                'minimum_students_per_question' => 20,
                'correct_rate_threshold_below_percentage' => 40,
            ],
        ];

        if ($questions->isEmpty()) {
            return $empty;
        }

        $publishedIds = $this->publishedQuestionIdsQuery($departmentId);

        // Keep one first graded answer per student/question in each source.
        // We merge the two sources below and retain the chronologically first
        // response, so retries never inflate the cohort denominator.
        $firstExamAnswers = DB::table('student_answers as sa')
            ->join('exam_attempts as ea', 'ea.id', '=', 'sa.attempt_id')
            ->join('users as student', 'student.id', '=', 'ea.user_id')
            ->join('roles as student_role', 'student_role.id', '=', 'student.role_id')
            ->where('student_role.slug', 'student')
            ->whereNotNull('sa.is_correct')
            ->whereNull('sa.deleted_at')
            ->whereNull('ea.deleted_at')
            ->whereIn('sa.question_id', $publishedIds)
            ->select([
                'ea.user_id',
                'sa.question_id',
                DB::raw('MIN(sa.id) as first_answer_id'),
            ])
            ->groupBy('ea.user_id', 'sa.question_id');

        $examAnswers = DB::table('student_answers as sa')
            ->joinSub($firstExamAnswers, 'first_exam', function ($join) {
                $join->on('sa.id', '=', 'first_exam.first_answer_id');
            })
            ->join('exam_attempts as ea', 'ea.id', '=', 'sa.attempt_id')
            ->select([
                'first_exam.user_id',
                'first_exam.question_id',
                'sa.is_correct',
                DB::raw('COALESCE(sa.answered_at, sa.first_answered_at, ea.start_time, ea.created_at) as event_at'),
                'sa.id as answer_id',
                DB::raw('0 as source_order'),
            ])
            ->get();

        $firstStudyQuizAnswers = DB::table('study_quiz_answers as sqa')
            ->join('study_quizzes as sq', 'sq.id', '=', 'sqa.study_quiz_id')
            ->join('users as student', 'student.id', '=', 'sq.student_id')
            ->join('roles as student_role', 'student_role.id', '=', 'student.role_id')
            ->where('student_role.slug', 'student')
            ->whereNotNull('sqa.is_correct')
            ->whereIn('sqa.question_id', $publishedIds)
            ->select([
                'sq.student_id as user_id',
                'sqa.question_id',
                DB::raw('MIN(sqa.id) as first_answer_id'),
            ])
            ->groupBy('sq.student_id', 'sqa.question_id');

        $studyQuizAnswers = DB::table('study_quiz_answers as sqa')
            ->joinSub($firstStudyQuizAnswers, 'first_quiz', function ($join) {
                $join->on('sqa.id', '=', 'first_quiz.first_answer_id');
            })
            ->select([
                'first_quiz.user_id',
                'first_quiz.question_id',
                'sqa.is_correct',
                'sqa.created_at as event_at',
                'sqa.id as answer_id',
                DB::raw('1 as source_order'),
            ])
            ->get();

        $firstAnswerByStudentQuestion = [];
        foreach ($examAnswers->concat($studyQuizAnswers)->sortBy([
            ['event_at', 'asc'],
            ['answer_id', 'asc'],
            ['source_order', 'asc'],
        ]) as $answer) {
            $key = (int) $answer->user_id.':'.(int) $answer->question_id;
            if (!array_key_exists($key, $firstAnswerByStudentQuestion)) {
                $firstAnswerByStudentQuestion[$key] = $answer;
            }
        }

        $answersByQuestion = collect($firstAnswerByStudentQuestion)->groupBy(
            fn ($answer) => (int) $answer->question_id
        );

        $difficultyKeys = ['very_difficult', 'difficult', 'medium', 'easy'];
        $difficultyCounts = array_fill_keys($difficultyKeys, 0);
        $difficultyRates = array_fill_keys($difficultyKeys, []);
        $legacyLevels = [
            'easy' => ['level' => 'easy', 'questions' => 0, 'average_correct_rate' => null],
            'medium' => ['level' => 'medium', 'questions' => 0, 'average_correct_rate' => null],
            'hard' => ['level' => 'hard', 'questions' => 0, 'average_correct_rate' => null],
        ];
        $legacyRates = ['easy' => [], 'medium' => [], 'hard' => []];
        $sampleBands = [
            'not_enough_data' => 0,
            'early_signal' => 0,
            'preliminary_estimate' => 0,
            'estimated' => 0,
            'high_confidence' => 0,
        ];
        $hardForEveryoneCount = 0;
        $classifiedCount = 0;
        // Questions with no graded responses are also explicitly counted as
        // insufficient data rather than disappearing from the sample report.
        $insufficientCount = max(0, $questions->count() - $answersByQuestion->count());
        $sampleBands['not_enough_data'] += $insufficientCount;

        foreach ($answersByQuestion as $questionAnswers) {
            $attemptCount = $questionAnswers->count();
            $correctCount = $questionAnswers->filter(fn ($answer) => (bool) $answer->is_correct)->count();
            $estimate = QuestionDifficultyClassifier::classify(
                $correctCount,
                $attemptCount,
                config('question_difficulty', [])
            );

            $sampleBands[$estimate['sample_status']]++;
            if ($estimate['difficulty'] === null) {
                $insufficientCount++;
                continue;
            }

            $classifiedCount++;
            $level = $estimate['difficulty'];
            $difficultyCounts[$level]++;
            $difficultyRates[$level][] = $estimate['adjusted_correct_rate'];

            // Preserve the previous three-level summary for existing consumers.
            $legacyLevel = in_array($level, ['very_difficult', 'difficult'], true)
                ? 'hard'
                : $level;
            $legacyLevels[$legacyLevel]['questions']++;
            $legacyRates[$legacyLevel][] = $estimate['adjusted_correct_rate'];

            if ($attemptCount >= 20 && $estimate['raw_correct_rate'] < 40) {
                $hardForEveryoneCount++;
            }
        }

        foreach ($legacyLevels as $level => &$row) {
            $row['average_correct_rate'] = count($legacyRates[$level]) > 0
                ? round(array_sum($legacyRates[$level]) / count($legacyRates[$level]), 1)
                : null;
        }
        unset($row);

        $byEmpiricalDifficulty = [];
        foreach ($difficultyKeys as $level) {
            $rates = $difficultyRates[$level];
            $byEmpiricalDifficulty[] = [
                'level' => $level,
                'questions' => $difficultyCounts[$level],
                'average_adjusted_correct_rate' => count($rates) > 0
                    ? round(array_sum($rates) / count($rates), 1)
                    : null,
            ];
        }

        return [
            'empirical_student_accuracy' => [
                'status' => $classifiedCount > 0 ? 'available' : 'insufficient_cohort_data',
                'minimum_students_per_question' => 5,
                'questions_with_sufficient_data' => $classifiedCount,
                'questions_with_insufficient_data' => $insufficientCount,
                'by_level' => array_values($legacyLevels),
                'by_empirical_difficulty' => $byEmpiricalDifficulty,
                'sample_confidence_bands' => $sampleBands,
                'method' => 'One first graded answer per unique student/question across exam attempts and study quizzes. Difficulty uses a Bayesian-smoothed correct rate with a neutral Beta(1,1) prior; admin difficulty is not overwritten.',
                'classification_thresholds' => [
                    'very_difficult' => '0-19%',
                    'difficult' => '20-39%',
                    'medium' => '40-69%',
                    'easy' => '70-100%',
                ],
            ],
            'hard_for_everyone' => [
                'status' => $hardForEveryoneCount > 0 ? 'available' : 'no_questions_meet_threshold',
                'question_count' => $hardForEveryoneCount,
                'minimum_students_per_question' => 20,
                'correct_rate_threshold_below_percentage' => 40,
                'method' => 'First graded answer per unique student/question; exam attempts and study quizzes are combined, retries are excluded.',
            ],
        ];
    }

    private function buildMistakeInsights($events, $eventsByQuestion, array $labels): array
    {
        $fixed = 0;
        $forgotten = 0;
        $notRetried = 0;
        $repeated = 0;
        $hotspots = [];

        foreach ($eventsByQuestion as $rows) {
            $ordered = $rows->sortBy([['event_at', 'asc'], ['id', 'asc'], ['source_order', 'asc']])->values();
            $wrongCount = $ordered->filter(fn ($row) => !(bool) $row->is_correct)->count();
            $latest = $ordered->last();
            $hadWrong = false;
            $hadCorrect = false;
            $forgottenThisQuestion = false;

            foreach ($ordered as $row) {
                if ((bool) $row->is_correct) {
                    $hadCorrect = true;
                } elseif ($hadCorrect) {
                    $forgottenThisQuestion = true;
                    break;
                } else {
                    $hadWrong = true;
                }
            }

            if ($hadWrong && (bool) $latest->is_correct) {
                $fixed++;
            }
            if ($forgottenThisQuestion) {
                $forgotten++;
            }
            if (!(bool) $latest->is_correct && $ordered->count() === 1) {
                $notRetried++;
            }
            if (!(bool) $latest->is_correct && $wrongCount >= 2) {
                $repeated++;
            }

            $topicId = $latest->topic_id ? (int) $latest->topic_id : null;
            if ($topicId && $wrongCount > 0) {
                $hotspots[$topicId] ??= [
                    'topic_id' => $topicId,
                    'topic_name' => $labels['topic'][$topicId] ?? 'Unnamed',
                    'wrong_answer_events' => 0,
                ];
                $hotspots[$topicId]['wrong_answer_events'] += $wrongCount;
            }
        }

        return [
            'fixed_mistake_questions' => $fixed,
            'forgotten_questions' => $forgotten,
            'not_retried_questions' => $notRetried,
            'repeated_miss_questions' => $repeated,
            'mistake_hotspots' => collect($hotspots)->sortByDesc('wrong_answer_events')->take(10)->values()->all(),
            'latest_wrong_question_count' => $eventsByQuestion->filter(function ($rows) {
                $latest = $rows->sortBy([['event_at', 'desc'], ['id', 'desc'], ['source_order', 'desc']])->first();
                return $latest && !(bool) $latest->is_correct;
            })->count(),
        ];
    }

    private function buildProgressInsights($events, $eventsByQuestion, $latestByQuestion, array $labels): array
    {
        $weekly = $this->accuracyTrend($events, 'week');
        $monthly = $this->accuracyTrend($events, 'month');
        $firstLatest = [];
        foreach ($eventsByQuestion as $questionId => $rows) {
            $ordered = $rows->sortBy([['event_at', 'asc'], ['id', 'asc'], ['source_order', 'asc']])->values();
            $firstLatest[$questionId] = ['first' => $ordered->first(), 'latest' => $ordered->last()];
        }
        $firstCorrect = collect($firstLatest)->filter(fn ($r) => (bool) $r['first']->is_correct)->count();
        $latestCorrect = $latestByQuestion->filter(fn ($r) => (bool) $r->is_correct)->count();
        $topicChanges = [];
        foreach ($firstLatest as $pair) {
            $topicId = $pair['latest']->topic_id;
            if (!$topicId) {
                continue;
            }
            $topicId = (int) $topicId;
            $topicChanges[$topicId] ??= ['topic_id' => $topicId, 'topic_name' => $labels['topic'][$topicId] ?? 'Unnamed', 'first_correct' => 0, 'latest_correct' => 0, 'questions' => 0];
            $topicChanges[$topicId]['questions']++;
            $topicChanges[$topicId]['first_correct'] += (bool) $pair['first']->is_correct ? 1 : 0;
            $topicChanges[$topicId]['latest_correct'] += (bool) $pair['latest']->is_correct ? 1 : 0;
        }
        $topicChanges = collect($topicChanges)->map(function ($row) {
            $row['first_accuracy'] = $this->percentage($row['first_correct'], $row['questions']);
            $row['latest_accuracy'] = $this->percentage($row['latest_correct'], $row['questions']);
            $row['change_percentage_points'] = round($row['latest_accuracy'] - $row['first_accuracy'], 1);
            return $row;
        })->filter(fn ($row) => $row['questions'] >= self::MIN_SAMPLE)->values();

        $now = Carbon::now(self::TIMEZONE);
        $notRevised = $latestByQuestion->filter(function ($row) use ($now) {
            return $row->event_at && $this->localTimestamp($row->event_at)->lt($now->copy()->subDays(14));
        })->count();

        $weeklyCounts = $events->groupBy(fn ($row) => $this->localTimestamp($row->event_at)->startOfWeek()->toDateString())
            ->map(fn ($rows) => $rows->count())
            ->sortKeys();

        return [
            'weekly_accuracy' => $weekly,
            'monthly_accuracy' => $monthly,
            'since_first_attempt_change_percentage_points' => $firstLatest
                ? round((($latestCorrect / count($firstLatest)) - ($firstCorrect / count($firstLatest))) * 100, 1) : null,
            'most_improved_topics' => $topicChanges->sortByDesc('change_percentage_points')->take(5)->values()->all(),
            'declining_topics' => $topicChanges->sortBy('change_percentage_points')->take(5)->values()->all(),
            'not_revised_in_14_days_questions' => $notRevised,
            'questions_per_week' => $weeklyCounts->map(fn ($count, $week) => ['week_start' => $week, 'answer_events' => $count])->values()->all(),
        ];
    }

    private function buildPeerComparisons(int $studentId, ?int $departmentId, ?int $universityId, $questions, array $labels): array
    {
        if ($questions->isEmpty()) {
            return ['status' => 'suppressed', 'reason' => 'No eligible published questions exist for this comparison cohort.'];
        }

        // MAX(answer id) is the deterministic latest-answer proxy for this
        // append-per-attempt table; answer IDs are monotonically assigned.
        $latest = DB::table('student_answers as sa')
            ->join('exam_attempts as ea', 'ea.id', '=', 'sa.attempt_id')
            ->whereNotNull('ea.user_id')
            ->whereNotNull('sa.is_correct')
            ->whereNull('sa.deleted_at')
            ->whereNull('ea.deleted_at')
            ->whereIn('sa.question_id', $this->publishedQuestionIdsQuery($departmentId))
            ->select('ea.user_id', 'sa.question_id', DB::raw('MAX(sa.id) as latest_answer_id'))
            ->groupBy('ea.user_id', 'sa.question_id');

        $studentScores = DB::table('student_answers as latest_answer')
            ->joinSub($latest, 'latest', function ($join) {
                $join->on('latest_answer.id', '=', 'latest.latest_answer_id');
            })
            ->join('users as peer', 'peer.id', '=', 'latest.user_id')
            ->join('roles as peer_role', 'peer_role.id', '=', 'peer.role_id')
            ->where('peer_role.slug', 'student')
            ->groupBy('peer.id', 'peer.department_id', 'peer.university_id')
            ->select([
                'peer.id as user_id',
                'peer.department_id',
                'peer.university_id',
                DB::raw('COUNT(*) as questions_count'),
                DB::raw('SUM(CASE WHEN latest_answer.is_correct = 1 THEN 1 ELSE 0 END) as correct_count'),
            ])
            ->havingRaw('COUNT(*) >= ?', [self::MIN_SAMPLE])
            ->get()
            ->map(function ($row) {
                $row->accuracy = $row->questions_count > 0
                    ? ((int) $row->correct_count / (int) $row->questions_count) * 100
                    : null;
                return $row;
            });

        $myScore = $studentScores->firstWhere('user_id', $studentId);
        if (!$myScore) {
            return [
                'status' => 'suppressed',
                'reason' => 'You need at least 10 distinct graded exam questions before your personal peer comparison can be calculated.',
                'minimum_eligible_students' => 20,
            ];
        }

        $globalCohort = $studentScores;
        $departmentCohort = $departmentId
            ? $studentScores->where('department_id', $departmentId)->values()
            : collect();
        $universityCohort = ($departmentId && $universityId)
            ? $studentScores->where('department_id', $departmentId)->where('university_id', $universityId)->values()
            : collect();

        $result = [
            'status' => 'available',
            'comparison_source' => 'latest graded exam answer per canonical question; study quiz answers are excluded from cohort comparisons',
            'minimum_eligible_students' => 20,
            'overall_percentile' => $globalCohort->count() >= 20
                ? [
                    'value' => round(($globalCohort->filter(fn ($row) => $row->accuracy <= $myScore->accuracy)->count() / $globalCohort->count()) * 100, 1),
                    'cohort_size' => $globalCohort->count(),
                    'student_accuracy' => round($myScore->accuracy, 1),
                ]
                : ['status' => 'suppressed', 'reason' => 'Fewer than 20 eligible students in the same published question bank.'],
            'department_average' => $departmentCohort->count() >= 20
                ? [
                    'accuracy_percentage' => round($departmentCohort->avg('accuracy'), 1),
                    'cohort_size' => $departmentCohort->count(),
                    'student_accuracy' => round($myScore->accuracy, 1),
                ]
                : ['status' => 'suppressed', 'reason' => 'Fewer than 20 eligible students in this department.'],
            'university_average' => $universityCohort->count() >= 20
                ? [
                    'accuracy_percentage' => round($universityCohort->avg('accuracy'), 1),
                    'cohort_size' => $universityCohort->count(),
                    'student_accuracy' => round($myScore->accuracy, 1),
                ]
                : ['status' => 'suppressed', 'reason' => 'Fewer than 20 eligible students in this university and department.'],
        ];

        $hardRows = DB::table('student_answers as latest_answer')
            ->joinSub($latest, 'latest', function ($join) {
                $join->on('latest_answer.id', '=', 'latest.latest_answer_id');
            })
            ->join('questions as q', 'q.id', '=', 'latest.question_id')
            ->join('users as peer', 'peer.id', '=', 'latest.user_id')
            ->join('roles as peer_role', 'peer_role.id', '=', 'peer.role_id')
            ->where('peer_role.slug', 'student')
            ->whereNotNull('q.topic_id')
            ->groupBy('q.id', 'q.topic_id')
            ->select([
                'q.id as question_id',
                'q.topic_id',
                DB::raw('COUNT(*) as student_count'),
                DB::raw('SUM(CASE WHEN latest_answer.is_correct = 1 THEN 1 ELSE 0 END) as correct_count'),
            ])
            ->havingRaw('COUNT(*) >= 20')
            ->havingRaw('(SUM(CASE WHEN latest_answer.is_correct = 1 THEN 1 ELSE 0 END) / COUNT(*)) < 0.4')
            ->get();

        $result['hard_for_everyone'] = $hardRows
            ->groupBy('topic_id')
            ->map(function ($rows, $topicId) use ($labels) {
                $rates = $rows->map(fn ($row) => ((int) $row->correct_count / (int) $row->student_count) * 100);
                return [
                    'topic_id' => (int) $topicId,
                    'topic_name' => $labels['topic'][(int) $topicId] ?? 'Unnamed',
                    'hard_question_count' => $rows->count(),
                    'average_correct_percentage' => round($rates->avg(), 1),
                    'minimum_students_per_question' => (int) $rows->min('student_count'),
                ];
            })
            ->sortBy('average_correct_percentage')
            ->take(10)
            ->values()
            ->all();

        return $result;
    }

    private function buildRevisionInsights($eventsByQuestion, array $labels): array
    {
        $intervals = [1, 3, 7, 14, 30];
        $byTopic = [];
        $today = Carbon::now(self::TIMEZONE)->toDateString();

        foreach ($eventsByQuestion as $rows) {
            $ordered = $rows->sortBy([['event_at', 'asc'], ['id', 'asc'], ['source_order', 'asc']])->values();
            $latest = $ordered->last();
            if (!$latest || !$latest->topic_id || !$latest->event_at) {
                continue;
            }

            $successStreak = 0;
            foreach ($ordered->reverse() as $row) {
                if (!(bool) $row->is_correct) {
                    break;
                }
                $successStreak++;
            }

            $intervalDays = $successStreak > 0
                ? $intervals[min($successStreak - 1, count($intervals) - 1)]
                : 0;
            $nextRevision = $successStreak > 0
                ? $this->localTimestamp($latest->event_at)->addDays($intervalDays)->toDateString()
                : $today;
            $topicId = (int) $latest->topic_id;

            $byTopic[$topicId] ??= [
                'topic_id' => $topicId,
                'topic_name' => $labels['topic'][$topicId] ?? 'Unnamed',
                'next_revision_date' => $nextRevision,
                'questions_due' => 0,
                'questions_tracked' => 0,
            ];
            $byTopic[$topicId]['questions_tracked']++;
            if ($nextRevision < $byTopic[$topicId]['next_revision_date']) {
                $byTopic[$topicId]['next_revision_date'] = $nextRevision;
            }
            if ($nextRevision <= $today) {
                $byTopic[$topicId]['questions_due']++;
            }
        }

        return [
            'schedule_version' => 'v1_1_3_7_14_30_days',
            'intervals_after_consecutive_successes' => $intervals,
            'topics' => collect($byTopic)->sortBy('next_revision_date')->values()->all(),
        ];
    }

    private function accuracyTrend($events, string $period): array
    {
        $buckets = [];
        foreach ($events as $event) {
            $date = $this->localTimestamp($event->event_at);
            $key = $period === 'week' ? $date->copy()->startOfWeek()->toDateString() : $date->copy()->startOfMonth()->toDateString();
            $buckets[$key][$event->question_id] = $event;
        }
        ksort($buckets);
        $result = [];
        foreach ($buckets as $key => $questions) {
            $correct = collect($questions)->filter(fn ($row) => (bool) $row->is_correct)->count();
            $result[] = [
                'period_start' => $key,
                'distinct_questions' => count($questions),
                'accuracy_percentage' => $this->percentage($correct, count($questions)),
            ];
        }
        return $result;
    }

    private function buildHabitsAndTime(int $studentId, $events, array $labels): array
    {
        $today = Carbon::now(self::TIMEZONE)->startOfDay();
        $answerDates = $events->map(fn ($row) => $this->localTimestamp($row->event_at)->toDateString());
        $analyticsDates = DB::table('user_daily_analytics')
            ->where('user_id', $studentId)
            ->where(function ($query) {
                $query->where('active_study_seconds', '>', 0)
                    ->orWhere('reading_sessions_count', '>', 0)
                    ->orWhere('short_notes_completed', '>', 0);
            })
            ->pluck('date')
            ->map(fn ($date) => Carbon::parse($date, self::TIMEZONE)->toDateString());
        $activeDates = $answerDates->concat($analyticsDates)->unique()->sort()->values();

        $activeSet = array_fill_keys($activeDates->all(), true);
        $streak = 0;
        $cursor = $today->copy();
        if (!isset($activeSet[$cursor->toDateString()])) {
            $cursor->subDay();
        }
        while (isset($activeSet[$cursor->toDateString()])) {
            $streak++;
            $cursor->subDay();
        }
        $last7 = $activeDates->filter(fn ($date) => Carbon::parse($date, self::TIMEZONE)->gte($today->copy()->subDays(6)))->count();
        $last30 = $activeDates->filter(fn ($date) => Carbon::parse($date, self::TIMEZONE)->gte($today->copy()->subDays(29)))->count();

        $timed = $events->filter(fn ($row) => (int) ($row->time_taken_seconds ?? 0) > 0);
        $times = $timed->pluck('time_taken_seconds')->map(fn ($value) => (int) $value)->sort()->values();
        $median = null;
        if ($times->count()) {
            $middle = (int) floor(($times->count() - 1) / 2);
            $median = $times->count() % 2 ? $times[$middle] : ($times[$middle] + $times[$middle + 1]) / 2;
        }
        $timingSampleReady = $timed->count() >= self::MIN_SAMPLE;
        $slowCorrect = $timingSampleReady && $median !== null
            ? $timed->filter(fn ($row) => (bool) $row->is_correct && $row->time_taken_seconds > $median)->count()
            : null;
        $fastWrong = $timingSampleReady && $median !== null
            ? $timed->filter(fn ($row) => !(bool) $row->is_correct && $row->time_taken_seconds < $median)->count()
            : null;
        $likelyGuess = $timingSampleReady
            ? $timed->filter(fn ($row) => (int) $row->time_taken_seconds <= 3)->count()
            : null;

        $courseSeconds = [];
        foreach ($timed as $row) {
            if (!$row->course_id) {
                continue;
            }
            $courseId = (int) $row->course_id;
            $courseSeconds[$courseId] ??= [
                'course_id' => $courseId,
                'course_name' => $labels['course'][$courseId] ?? 'Unnamed',
                'seconds' => 0,
            ];
            $courseSeconds[$courseId]['seconds'] += (int) $row->time_taken_seconds;
        }
        $totalSeconds = $timed->sum(fn ($row) => (int) $row->time_taken_seconds);
        $recentExamQuestionCounts = DB::table('exam_attempts')
            ->where('user_id', $studentId)
            ->where('status', 'completed')
            ->whereNotNull('completed_at')
            ->where('total_questions', '>', 0)
            ->orderByDesc('completed_at')
            ->limit(5)
            ->pluck('total_questions')
            ->map(fn ($value) => (int) $value);
        $typicalExamQuestionCount = $recentExamQuestionCounts->count() > 0
            ? $recentExamQuestionCounts->avg()
            : null;
        $estimatedExamSeconds = $timingSampleReady && $typicalExamQuestionCount !== null
            ? (int) round(($totalSeconds / $timed->count()) * $typicalExamQuestionCount)
            : null;
        foreach ($courseSeconds as &$row) {
            $row['time_share_percentage'] = $totalSeconds > 0
                ? round(($row['seconds'] / $totalSeconds) * 100, 1)
                : null;
        }
        unset($row);

        return [
            'active_dates' => $activeDates->all(),
            'current_streak_days' => $streak,
            'active_days_last_7_days' => $last7,
            'active_days_last_30_days' => $last30,
            'time' => [
                'timed_answer_events' => $timed->count(),
                'average_seconds_per_question' => $timed->count() > 0 ? round($totalSeconds / $timed->count(), 1) : null,
                'median_seconds_per_question' => $median !== null ? round($median, 1) : null,
                'slow_but_correct_count' => $slowCorrect,
                'fast_but_wrong_count' => $fastWrong,
                'likely_guess_heuristic_count' => $likelyGuess,
                'likely_guess_threshold_seconds' => 3,
                'timing_sample_status' => $timingSampleReady ? 'sufficient_data' : 'insufficient_data',
                'estimated_exam_duration_seconds' => $estimatedExamSeconds,
                'typical_exam_question_count' => $typicalExamQuestionCount !== null ? round($typicalExamQuestionCount, 1) : null,
                'exam_duration_basis' => $estimatedExamSeconds !== null ? 'Average measured answer time × average question count from the last five completed attempts.' : 'Insufficient timed answers or completed exam history.',
                'time_by_course' => collect($courseSeconds)->sortByDesc('seconds')->values()->all(),
            ],
        ];
    }

    private function buildPlanPeerPace(?int $departmentId, float $currentCompletion): array
    {
        if (!$departmentId) {
            return ['status' => 'suppressed', 'reason' => 'A department is required for a comparable plan cohort.', 'minimum_eligible_students' => 20];
        }

        $latestActivePlans = DB::table('study_plans as candidate')
            ->join('users as student', 'student.id', '=', 'candidate.student_id')
            ->join('roles as student_role', 'student_role.id', '=', 'student.role_id')
            ->where('student_role.slug', 'student')
            ->where('candidate.department_id', $departmentId)
            ->where('candidate.status', 'active')
            ->select('candidate.student_id', DB::raw('MAX(candidate.id) as latest_plan_id'))
            ->groupBy('candidate.student_id');

        $cohort = DB::table('study_plans as plan')
            ->joinSub($latestActivePlans, 'latest_plans', function ($join) {
                $join->on('plan.id', '=', 'latest_plans.latest_plan_id');
            })
            ->join('study_plan_tasks as task', 'task.study_plan_id', '=', 'plan.id')
            ->groupBy('plan.student_id')
            ->select([
                'plan.student_id',
                DB::raw('COUNT(task.id) as total_tasks'),
                DB::raw("SUM(CASE WHEN task.status = 'completed' THEN 1 ELSE 0 END) as completed_tasks"),
            ])
            ->havingRaw('COUNT(task.id) > 0')
            ->get()
            ->map(fn ($row) => ((int) $row->completed_tasks / (int) $row->total_tasks) * 100);

        if ($cohort->count() < 20) {
            return [
                'status' => 'suppressed',
                'reason' => 'Fewer than 20 students have an active study plan with tasks in this department.',
                'minimum_eligible_students' => 20,
            ];
        }

        $average = round($cohort->avg(), 1);
        return [
            'status' => 'available',
            'cohort_size' => $cohort->count(),
            'average_completion_percentage' => $average,
            'student_completion_percentage' => round($currentCompletion, 1),
            'difference_percentage_points' => round($currentCompletion - $average, 1),
            'method' => 'Latest active plan per student in the same department; only aggregate completion percentages are returned.',
        ];
    }

    private function buildMockExamInsights(int $studentId, ?int $departmentId, array $labels): array
    {
        $attempts = DB::table('exam_attempts as ea')
            ->join('exams as exam', 'exam.id', '=', 'ea.exam_id')
            ->join('exam_categories as category', 'category.id', '=', 'exam.category_id')
            ->join('exam_modes as mode', 'mode.id', '=', 'ea.exam_mode_id')
            ->where('ea.user_id', $studentId)
            ->where('ea.status', 'completed')
            ->where('mode.name', 'test')
            ->where('category.is_real_exam', false)
            ->whereNull('ea.deleted_at')
            ->whereNull('exam.deleted_at')
            ->orderByRaw('COALESCE(ea.completed_at, ea.end_time, ea.updated_at) DESC')
            ->limit(5)
            ->select([
                'ea.id',
                'exam.exam_title',
                'ea.total_questions',
                'ea.time_taken',
                'ea.completed_at',
                'ea.end_time',
                'ea.updated_at',
            ])
            ->get();

        if ($attempts->isEmpty()) {
            return [
                'status' => 'no_completed_mock_tests',
                'attempts_count' => 0,
                'attempts' => [],
                'mode' => 'test',
                'note' => 'Only completed test-mode attempts from non-real-exam categories are included.',
            ];
        }

        $attemptIds = $attempts->pluck('id')->map(fn ($id) => (int) $id)->all();
        $questionScope = $this->publishedQuestionIdsQuery($departmentId);

        $overallRows = DB::table('student_answers as sa')
            ->join('exam_attempts as ea', 'ea.id', '=', 'sa.attempt_id')
            ->join('questions as q', 'q.id', '=', 'sa.question_id')
            ->whereIn('ea.id', $attemptIds)
            ->whereIn('sa.question_id', $questionScope)
            ->whereNotNull('sa.is_correct')
            ->whereNull('sa.deleted_at')
            ->where('q.approved', true)
            ->groupBy('ea.id')
            ->select([
                'ea.id as attempt_id',
                DB::raw('COUNT(DISTINCT sa.question_id) as attempted_questions'),
                DB::raw('SUM(CASE WHEN sa.is_correct = 1 THEN 1 ELSE 0 END) as correct_questions'),
            ])
            ->get()
            ->keyBy('attempt_id');

        $breakdownRows = DB::table('student_answers as sa')
            ->join('exam_attempts as ea', 'ea.id', '=', 'sa.attempt_id')
            ->join('questions as q', 'q.id', '=', 'sa.question_id')
            ->whereIn('ea.id', $attemptIds)
            ->whereIn('sa.question_id', $this->publishedQuestionIdsQuery($departmentId))
            ->whereNotNull('sa.is_correct')
            ->whereNull('sa.deleted_at')
            ->where('q.approved', true)
            ->groupBy('ea.id', 'q.course_id', 'q.bloom_level')
            ->select([
                'ea.id as attempt_id',
                'q.course_id',
                'q.bloom_level',
                DB::raw('COUNT(DISTINCT sa.question_id) as attempted_questions'),
                DB::raw('SUM(CASE WHEN sa.is_correct = 1 THEN 1 ELSE 0 END) as correct_questions'),
            ])
            ->get();

        $byAttempt = [];
        foreach ($breakdownRows as $row) {
            $attemptId = (int) $row->attempt_id;
            $byAttempt[$attemptId] ??= ['by_course' => [], 'by_bloom_level' => [], 'by_course_and_bloom' => []];
            $attempted = (int) $row->attempted_questions;
            $correct = (int) $row->correct_questions;
            $bloomLevel = $this->normalizeBloom($row->bloom_level);

            if ($row->course_id) {
                $courseId = (int) $row->course_id;
                $byAttempt[$attemptId]['by_course'][$courseId] ??= [
                    'course_id' => $courseId,
                    'course_name' => $labels['course'][$courseId] ?? 'Unnamed',
                    'attempted_questions' => 0,
                    'correct_questions' => 0,
                ];
                $byAttempt[$attemptId]['by_course'][$courseId]['attempted_questions'] += $attempted;
                $byAttempt[$attemptId]['by_course'][$courseId]['correct_questions'] += $correct;
            }

            if ($bloomLevel) {
                $byAttempt[$attemptId]['by_bloom_level'][$bloomLevel] ??= [
                    'level' => $bloomLevel,
                    'attempted_questions' => 0,
                    'correct_questions' => 0,
                ];
                $byAttempt[$attemptId]['by_bloom_level'][$bloomLevel]['attempted_questions'] += $attempted;
                $byAttempt[$attemptId]['by_bloom_level'][$bloomLevel]['correct_questions'] += $correct;

                if ($row->course_id) {
                    $courseId = (int) $row->course_id;
                    $byAttempt[$attemptId]['by_course_and_bloom'][$courseId] ??= [
                        'course_id' => $courseId,
                        'course_name' => $labels['course'][$courseId] ?? 'Unnamed',
                        'levels' => [],
                    ];
                    $byAttempt[$attemptId]['by_course_and_bloom'][$courseId]['levels'][$bloomLevel] ??= [
                        'level' => $bloomLevel,
                        'attempted_questions' => 0,
                        'correct_questions' => 0,
                    ];
                    $byAttempt[$attemptId]['by_course_and_bloom'][$courseId]['levels'][$bloomLevel]['attempted_questions'] += $attempted;
                    $byAttempt[$attemptId]['by_course_and_bloom'][$courseId]['levels'][$bloomLevel]['correct_questions'] += $correct;
                }
            }
        }

        $results = [];
        foreach ($attempts as $attempt) {
            $attemptId = (int) $attempt->id;
            $overall = $overallRows->get($attemptId);
            $attempted = (int) ($overall->attempted_questions ?? 0);
            $correct = (int) ($overall->correct_questions ?? 0);
            $details = $byAttempt[$attemptId] ?? ['by_course' => [], 'by_bloom_level' => [], 'by_course_and_bloom' => []];

            foreach ($details['by_course'] as &$course) {
                $course['accuracy_percentage'] = $this->percentage($course['correct_questions'], $course['attempted_questions']);
            }
            unset($course);
            foreach ($details['by_bloom_level'] as &$level) {
                $level['accuracy_percentage'] = $this->percentage($level['correct_questions'], $level['attempted_questions']);
            }
            unset($level);
            foreach ($details['by_course_and_bloom'] as &$course) {
                foreach ($course['levels'] as &$level) {
                    $level['accuracy_percentage'] = $this->percentage($level['correct_questions'], $level['attempted_questions']);
                }
                unset($level);
                $course['levels'] = array_values($course['levels']);
            }
            unset($course);

            $completedAt = $attempt->completed_at ?: ($attempt->end_time ?: $attempt->updated_at);
            $results[] = [
                'attempt_id' => $attemptId,
                'exam_title' => $attempt->exam_title,
                'completed_date' => $completedAt ? $this->localTimestamp($completedAt)->toDateString() : null,
                'attempted_questions' => $attempted,
                'total_questions' => $attempt->total_questions ? (int) $attempt->total_questions : null,
                'correct_questions' => $correct,
                'accuracy_percentage' => $this->percentage($correct, $attempted),
                'time_taken_seconds' => $attempt->time_taken ? (int) $attempt->time_taken : null,
                'by_course' => array_values($details['by_course']),
                'by_bloom_level' => array_values($details['by_bloom_level']),
                'by_course_and_bloom' => array_values($details['by_course_and_bloom']),
            ];
        }

        return [
            'status' => 'available',
            'attempts_count' => count($results),
            'attempts' => $results,
            'mode' => 'test',
            'note' => 'Only completed test-mode attempts from non-real-exam categories are included.',
        ];
    }

    private function buildStudyPlanInsights(int $studentId, array $activeDates, array $groups, array $readiness, ?int $studyPlanId = null): array
    {
        $planQuery = DB::table('study_plans')
            ->where('student_id', $studentId)
            ->where('status', 'active');

        if ($studyPlanId !== null) {
            $planQuery->where('id', $studyPlanId);
        }

        $plan = $planQuery->orderByDesc('created_at')->first();
        if (!$plan) {
            return ['status' => 'no_active_plan', 'plan_reorder' => [], 'last_week_plan' => []];
        }

        $tasks = DB::table('study_plan_tasks as task')
            ->leftJoin('study_plan_targets as target', 'target.id', '=', 'task.study_plan_target_id')
            ->leftJoin('courses as target_course', 'target_course.id', '=', 'target.course_id')
            ->leftJoin('chapters as target_chapter', 'target_chapter.id', '=', 'target.chapter_id')
            ->leftJoin('topics as target_topic', 'target_topic.id', '=', 'target.topic_id')
            ->leftJoin('chapters as target_topic_chapter', 'target_topic_chapter.id', '=', 'target_topic.chapter_id')
            ->leftJoin('sub_topics as target_subtopic', 'target_subtopic.id', '=', 'target.sub_topic_id')
            ->leftJoin('topics as subtopic_parent', 'subtopic_parent.id', '=', 'target_subtopic.topic_id')
            ->leftJoin('chapters as subtopic_parent_chapter', 'subtopic_parent_chapter.id', '=', 'subtopic_parent.chapter_id')
            ->select([
                'task.*',
                'target.target_type',
                'target.course_id as target_course_id',
                'target.chapter_id as target_chapter_id',
                'target.topic_id as target_topic_id',
                'target.sub_topic_id as target_sub_topic_id',
                DB::raw('COALESCE(target_course.id, target_chapter.course_id, target_topic_chapter.course_id, subtopic_parent_chapter.course_id) as resolved_course_id'),
            ])
            ->where('task.study_plan_id', $plan->id)
            ->get();

        $total = $tasks->count();
        $completed = $tasks->where('status', 'completed')->count();
        // Skipped tasks are historical decisions, not outstanding work.
        $remaining = $tasks->whereIn('status', ['pending', 'in_progress', 'missed'])->count();
        $today = Carbon::now(self::TIMEZONE)->startOfDay();
        $overdue = $tasks->filter(function ($task) use ($today) {
            return $task->scheduled_date
                && Carbon::parse($task->scheduled_date, self::TIMEZONE)->lt($today)
                && in_array($task->status, ['pending', 'in_progress', 'missed'], true);
        })->count();
        $examDate = $plan->exam_date ? Carbon::parse($plan->exam_date, self::TIMEZONE)->startOfDay() : null;
        $daysLeft = $examDate && $examDate->gte($today) ? max(1, $today->diffInDays($examDate)) : null;
        $dailyTarget = $daysLeft ? (int) ceil($remaining / $daysLeft) : null;
        $recentActiveDays = collect($activeDates)->filter(fn ($date) => Carbon::parse($date, self::TIMEZONE)->gte($today->copy()->subDays(29)))->count();
        $recentCompleted = $tasks->filter(function ($task) use ($today) {
            return $task->status === 'completed' && $task->completed_at
                && $this->localTimestamp($task->completed_at)->gte($today->copy()->subDays(6));
        })->count();
        $dailyPace = $recentCompleted / 7;
        $finishDays = $recentActiveDays >= 7 && $dailyPace > 0 ? (int) ceil($remaining / $dailyPace) : null;
        $completionPercentage = $total > 0 ? round(($completed / $total) * 100, 1) : null;
        $peerPlanPace = $completionPercentage !== null
            ? $this->buildPlanPeerPace($plan->department_id ? (int) $plan->department_id : null, $completionPercentage)
            : ['status' => 'suppressed', 'reason' => 'The active plan has no tasks to compare.', 'minimum_eligible_students' => 20];
        $finishDate = $finishDays !== null ? $today->copy()->addDays($finishDays)->toDateString() : null;

        $dueThroughToday = $tasks->filter(fn ($task) => !in_array($task->status, ['skipped', 'unscheduled'], true) && $task->scheduled_date && Carbon::parse($task->scheduled_date, self::TIMEZONE)->lte($today))->count();
        $completedThroughToday = $tasks->filter(fn ($task) => $task->status === 'completed' && $task->completed_at
            && $this->localTimestamp($task->completed_at)->lte($today->copy()->endOfDay()))->count();

        $groupMaps = [
            'course' => collect($groups['course'])->keyBy('id'),
            'chapter' => collect($groups['chapter'])->keyBy('id'),
            'topic' => collect($groups['topic'])->keyBy('id'),
            'sub_topic' => collect($groups['subtopic'])->keyBy('id'),
        ];
        $courseWeights = collect($readiness['course_breakdown'] ?? [])->keyBy('course_id');
        $reorder = [];

        foreach ($tasks as $task) {
            if (in_array($task->status, ['completed', 'skipped'], true)) {
                continue;
            }
            $targetType = (string) ($task->target_type ?? '');
            $targetId = match ($targetType) {
                'course' => $task->target_course_id,
                'chapter' => $task->target_chapter_id,
                'topic' => $task->target_topic_id,
                'sub_topic' => $task->target_sub_topic_id,
                default => null,
            };
            $stat = $targetId && isset($groupMaps[$targetType])
                ? $groupMaps[$targetType]->get((int) $targetId)
                : null;
            $attemptedQuestions = (int) ($stat['attempted_questions'] ?? 0);
            $availableQuestions = (int) ($stat['available_questions'] ?? 0);
            $mastery = $attemptedQuestions > 0 && $stat
                ? (float) $stat['accuracy_percentage']
                : null;
            $evidenceStatus = $availableQuestions <= 0
                ? 'no_question_bank_evidence'
                : ($attemptedQuestions === 0
                    ? 'not_practised'
                    : ($attemptedQuestions < self::MIN_SAMPLE ? 'insufficient_evidence' : 'measured'));

            $courseWeight = $task->resolved_course_id ? $courseWeights->get((int) $task->resolved_course_id) : null;
            $taskWeight = $courseWeight['weight_percentage'] ?? ($task->blueprint_weight ? (float) $task->blueprint_weight : 1.0);
            $weightSource = $courseWeight ? 'validated_department_blueprint' : ($task->blueprint_weight ? 'stored_task_blueprint_weight' : 'equal_weight_fallback');

            // No practice is an unassessed coverage gap, not zero mastery.
            // Keep it actionable without telling the student they are weak.
            $priorityBase = match ($evidenceStatus) {
                'not_practised' => 1.0,
                'no_question_bank_evidence' => 0.25,
                default => max(0.0, 1 - ((float) ($mastery ?? 50.0) / 100)),
            };
            $priorityScore = $priorityBase * (float) $taskWeight;
            $priorityReason = match ($evidenceStatus) {
                'not_practised' => 'This area has available questions but has not been practised yet. Start with learning and an initial assessment.',
                'no_question_bank_evidence' => 'No eligible published questions are mapped to this area. Use available learning materials and review the question-bank mapping.',
                'insufficient_evidence' => 'There are not yet enough distinct answered questions to classify mastery. Continue focused practice.',
                default => $mastery < 80
                    ? 'Measured practice shows a mastery gap. Review the material and practise fresh questions.'
                    : 'Measured practice is strong. Keep this area through spaced revision rather than repeated basic practice.',
            };
            $isOverdue = $task->scheduled_date
                && Carbon::parse($task->scheduled_date, self::TIMEZONE)->lt($today)
                && in_array($task->status, ['pending', 'in_progress', 'missed'], true);

            $reorder[] = [
                'task_id' => (int) $task->id,
                'title' => $task->title,
                'status' => $task->status,
                'target_type' => $targetType ?: null,
                'target_id' => $targetId ? (int) $targetId : null,
                'mastery_percentage' => $mastery !== null ? round($mastery, 1) : null,
                'evidence_status' => $evidenceStatus,
                'attempted_questions' => $attemptedQuestions,
                'available_questions' => $availableQuestions,
                'coverage_percentage' => $stat['coverage_percentage'] ?? null,
                'weight' => round((float) $taskWeight, 2),
                'weight_source' => $weightSource,
                'priority_score' => round($priorityScore, 3),
                'priority_reason' => $priorityReason,
                'scheduled_date' => $task->status === 'unscheduled' ? null : $task->scheduled_date,
                'overdue' => (bool) $isOverdue,
                'needs_scheduling' => $task->status === 'unscheduled',
            ];
        }

        $orderedTasks = collect($reorder)->sortBy([
            ['overdue', 'desc'],
            ['needs_scheduling', 'desc'],
            ['priority_score', 'desc'],
            ['scheduled_date', 'asc'],
        ])->values()->all();

        return [
            'status' => 'active',
            'plan_id' => (int) $plan->id,
            'completion_percentage' => $completionPercentage,
            'completed_tasks' => $completed,
            'total_tasks' => $total,
            'remaining_tasks' => $remaining,
            'overdue_tasks' => $overdue,
            'tasks_ahead_or_behind_due_count' => $completedThroughToday - $dueThroughToday,
            'days_until_exam' => $daysLeft,
            'daily_target_tasks' => $dailyTarget,
            'estimated_finish_in_days' => $finishDays,
            'estimated_finish_date' => $finishDate,
            'finish_estimate_status' => $finishDays === null ? 'insufficient_recent_activity' : 'estimate',
            'peer_plan_pace' => $peerPlanPace,
            'plan_reorder' => $orderedTasks,
            'last_week_plan' => array_slice($orderedTasks, 0, 7),
        ];
    }

    private function blueprintWeights(?int $departmentId, array $courseLabels): array
    {
        if (!$departmentId) {
            return ['status' => 'unavailable', 'reason' => 'The student profile has no department assigned.', 'weights' => []];
        }

        $blueprint = DB::table('blueprints')
            ->where('department_id', $departmentId)
            ->where('is_active', true)
            ->orderByDesc('published_date')
            ->orderByDesc('id')
            ->first();

        if (!$blueprint) {
            return ['status' => 'unavailable', 'reason' => 'No active department blueprint was found.', 'weights' => []];
        }

        $themes = DB::table('blueprint_themes')
            ->where('blueprint_id', $blueprint->id)
            ->get();

        if ($themes->isEmpty()) {
            return ['status' => 'invalid', 'reason' => 'The active blueprint has no themes to validate.', 'weights' => []];
        }

        $themeTotal = (float) $themes->sum(fn ($theme) => (float) $theme->theme_share_percentage);
        if (abs($themeTotal - 100) > 0.1) {
            return ['status' => 'invalid', 'reason' => 'Theme shares do not sum to 100%; weighted readiness is suppressed.', 'weights' => []];
        }

        $weights = [];
        foreach ($themes as $theme) {
            $courses = DB::table('blueprint_courses')
                ->where('blueprint_theme_id', $theme->id)
                ->get();

            if ($courses->isEmpty()) {
                return ['status' => 'invalid', 'reason' => 'A blueprint theme has no course weights; weighted readiness is suppressed.', 'weights' => []];
            }

            $courseTotal = (float) $courses->sum(fn ($course) => (float) $course->weight_percentage);
            if (abs($courseTotal - 100) > 0.1) {
                return ['status' => 'invalid', 'reason' => 'Course weights within a blueprint theme do not sum to 100%; weighted readiness is suppressed.', 'weights' => []];
            }

            foreach ($courses as $course) {
                $courseId = (int) $course->course_id;
                $effectiveWeight = ((float) $theme->theme_share_percentage * (float) $course->weight_percentage) / 100;
                $weights[$courseId] ??= [
                    'course_id' => $courseId,
                    'course_name' => $courseLabels[$courseId] ?? 'Unnamed',
                    'weight_percentage' => 0.0,
                ];
                $weights[$courseId]['weight_percentage'] += $effectiveWeight;
            }
        }

        $effectiveTotal = array_sum(array_column($weights, 'weight_percentage'));
        if (abs($effectiveTotal - 100) > 0.1) {
            return ['status' => 'invalid', 'reason' => 'Effective course weights do not sum to 100%; weighted readiness is suppressed.', 'weights' => []];
        }

        return [
            'status' => 'available',
            'blueprint_id' => (int) $blueprint->id,
            'weights' => array_values($weights),
            'total_weight_percentage' => round($effectiveTotal, 2),
        ];
    }

    private function buildReadiness(array $blueprint, array $courseGroups): array
    {
        if ($blueprint['status'] !== 'available') {
            return [
                'status' => 'unavailable',
                'score' => null,
                'readiness_percentage' => null,
                'reason' => $blueprint['reason'] ?? 'Blueprint weights are unavailable.',
                'course_breakdown' => [],
            ];
        }

        $coursesById = collect($courseGroups)->keyBy('id');
        $availableQuestions = 0;
        $attemptedQuestions = 0;
        $weightedReadiness = 0.0;
        $assessedWeightPercentage = 0.0;
        $courseBreakdown = [];
        $scoreGains = [];
        $unassessedCourses = [];

        foreach ($blueprint['weights'] as $weight) {
            $course = $coursesById->get($weight['course_id']);
            if (!$course || (int) $course['available_questions'] === 0) {
                return [
                    'status' => 'unavailable',
                    'score' => null,
                    'readiness_percentage' => null,
                    'reason' => 'A weighted blueprint course has no published questions in the student question bank; weights were not redistributed.',
                    'course_breakdown' => $courseBreakdown,
                ];
            }

            $attempted = (int) $course['attempted_questions'];
            $available = (int) $course['available_questions'];
            $weightPercentage = (float) $weight['weight_percentage'];
            $hasEnoughEvidence = $attempted >= self::MIN_SAMPLE;
            $mastery = $hasEnoughEvidence ? (float) $course['accuracy_percentage'] : null;

            $attemptedQuestions += $attempted;
            $availableQuestions += $available;

            if ($hasEnoughEvidence && $mastery !== null) {
                $weightedReadiness += ($mastery * $weightPercentage) / 100;
                $assessedWeightPercentage += $weightPercentage;
                $scoreGains[] = [
                    'course_id' => $weight['course_id'],
                    'course_name' => $weight['course_name'],
                    'weight_percentage' => round($weightPercentage, 2),
                    'mastery_percentage' => round($mastery, 1),
                    'coverage_percentage' => $this->percentage($attempted, $available),
                    'potential_gain_points' => round((1 - ($mastery / 100)) * $weightPercentage, 2),
                ];
            } else {
                $unassessedCourses[] = $weight['course_name'];
            }

            $courseBreakdown[] = [
                'course_id' => $weight['course_id'],
                'course_name' => $weight['course_name'],
                'weight_percentage' => round($weightPercentage, 2),
                'mastery_percentage' => $mastery !== null ? round($mastery, 1) : null,
                'coverage_percentage' => $this->percentage($attempted, $available),
                'attempted_questions' => $attempted,
                'available_questions' => $available,
                'sample_status' => $hasEnoughEvidence ? 'sufficient_data' : 'insufficient_data',
                'evidence_status' => $hasEnoughEvidence ? 'measured' : ($attempted > 0 ? 'insufficient_evidence' : 'not_practised'),
            ];
        }

        $allCoursesAssessed = empty($unassessedCourses);
        $score = $allCoursesAssessed ? round($weightedReadiness, 1) : null;
        $measuredPortionMastery = $assessedWeightPercentage > 0
            ? round($weightedReadiness / ($assessedWeightPercentage / 100), 1)
            : null;

        return [
            'status' => $allCoursesAssessed ? 'available' : 'insufficient_evidence',
            'score' => $score,
            'readiness_percentage' => $score,
            'measured_portion_mastery' => $measuredPortionMastery,
            'assessed_blueprint_weight_percentage' => round($assessedWeightPercentage, 1),
            'evidence_sufficient' => $allCoursesAssessed,
            'minimum_questions_per_course' => self::MIN_SAMPLE,
            'unassessed_courses' => $unassessedCourses,
            'coverage' => $this->coverage($attemptedQuestions, $availableQuestions),
            'coverage_percentage' => $this->percentage($attemptedQuestions, $availableQuestions),
            'questions_attempted' => $attemptedQuestions,
            'assessed_courses' => count($blueprint['weights']) - count($unassessedCourses),
            'total_courses' => count($blueprint['weights']),
            'course_breakdown' => $courseBreakdown,
            'biggest_score_gains' => collect($scoreGains)->sortByDesc('potential_gain_points')->take(5)->values()->all(),
            'reason' => $allCoursesAssessed
                ? 'This is a blueprint-weighted mastery summary based on at least ' . self::MIN_SAMPLE . ' distinct answered questions in every weighted course. It is not a pass probability.'
                : 'A readiness score is withheld because some blueprint-weighted courses do not yet have at least ' . self::MIN_SAMPLE . ' distinct answered questions. Unpractised courses are unassessed, not zero mastery.',
            'interpretation' => 'Weighted mastery estimate, not a pass probability.',
        ];
    }

        private function buildNextActions(array $groups, array $readiness): array
    {
        if ($readiness['status'] === 'available' && !empty($readiness['biggest_score_gains'])) {
            return collect($readiness['biggest_score_gains'])->take(3)->map(fn ($row) => [
                'course_id' => $row['course_id'],
                'course_name' => $row['course_name'],
                'mastery_percentage' => $row['mastery_percentage'],
                'coverage_percentage' => $row['coverage_percentage'],
                'weight_percentage' => $row['weight_percentage'],
                'potential_gain_points' => $row['potential_gain_points'],
                'reason' => 'High blueprint-weighted mastery gap; use the course coverage and sample size to guide revision.',
            ])->values()->all();
        }

        return collect($groups['topic'])
            ->filter(fn ($row) => $row['attempted_questions'] >= self::MIN_SAMPLE && $row['accuracy_percentage'] < 80)
            ->sortBy([['accuracy_percentage', 'asc'], ['coverage_percentage', 'asc']])
            ->take(3)
            ->map(fn ($row) => [
                'topic_id' => $row['id'],
                'topic_name' => $row['name'],
                'mastery_percentage' => $row['accuracy_percentage'],
                'coverage_percentage' => $row['coverage_percentage'],
                'reason' => 'Low latest-attempt mastery; blueprint weighting is not available for prioritization.',
            ])->values()->all();
    }

    private function coverage(int $attempted, int $available): array
    {
        return [
            'attempted_questions' => $attempted,
            'available_questions' => $available,
            'coverage_percentage' => $this->percentage($attempted, $available),
            'status' => $available > 0 ? 'available' : 'no_available_questions',
        ];
    }

    /**
     * Database timestamps are stored in UTC (config/app.php). Convert them to
     * the student's local timezone before deriving calendar dates or streaks.
     */
    private function localTimestamp($value): Carbon
    {
        return Carbon::parse($value, 'UTC')->setTimezone(self::TIMEZONE);
    }

    private function percentage(int|float $numerator, int|float $denominator): ?float
    {
        return $denominator > 0 ? round(($numerator / $denominator) * 100, 1) : null;
    }

    private function normalizeBloom(?string $value): ?string
    {
        $value = strtolower(trim((string) $value));
        $map = [
            'remembering' => 'remember',
            'knowledge' => 'remember',
            'comprehension' => 'understand',
            'understanding' => 'understand',
            'application' => 'apply',
            'analysis' => 'analyze',
            'evaluation' => 'evaluate',
            'creation' => 'create',
            'synthesis' => 'create',
        ];
        $value = $map[$value] ?? $value;
        return in_array($value, self::BLOOM_ORDER, true) ? $value : null;
    }

    private function normalizeDifficulty(?string $value): ?string
    {
        $value = strtolower(trim((string) $value));
        $map = [
            'very easy' => 'easy',
            'very_easy' => 'easy',
            'easy' => 'easy',
            'medium' => 'medium',
            'moderate' => 'medium',
            'hard' => 'hard',
            'difficult' => 'hard',
            'very hard' => 'hard',
            'very_hard' => 'hard',
        ];
        return $map[$value] ?? null;
    }
}
