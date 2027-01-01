<?php

namespace App\Services;

use App\Models\Blueprint;
use App\Models\BlueprintArea;
use App\Models\Course;
use App\Models\ExamAttempt;
use App\Models\StudentTopicPerformance;
use App\Models\SubTopic;
use App\Models\StudyPlan;
use App\Models\StudyPlanTask;
use App\Models\StudyQuizAnswer;
use App\Models\StudyPlanTarget;
use App\Models\Topic;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AdaptiveStudyPlanService
{
    /**
     * Return measured topic evidence for the student's department plan.
     * This is deliberately not an exam-pass prediction.
     */
    public function summary(StudyPlan $plan): array
    {
        $courseIds = $plan->targets()
            ->where('target_type', 'course')
            ->pluck('course_id')
            ->filter()
            ->unique()
            ->values();

        if ($courseIds->isEmpty()) {
            $courseIds = Course::whereHas('departments', fn ($query) =>
                $query->where('departments.id', $plan->department_id)
            )->pluck('courses.id');
        }

        $topics = Topic::where('is_active', true)
            ->whereHas('chapter', fn ($query) => $query->whereIn('course_id', $courseIds))
            ->with('chapter.course')
            ->get();

        $performances = StudentTopicPerformance::where('student_id', $plan->student_id)
            ->whereIn('topic_id', $topics->pluck('id'))
            ->get()
            ->keyBy('topic_id');

        $questionsAttempted = (int) $performances->sum('total_questions');
        $assessedTopics = $performances->filter(fn ($row) => (int) $row->total_questions > 0);
        $weakTopics = $assessedTopics
            ->filter(fn ($row) => (int) $row->total_questions >= 5 && (float) $row->mastery_score < 65)
            ->sortBy('mastery_score')
            ->values()
            ->map(function ($row) use ($topics) {
                $topic = $topics->firstWhere('id', $row->topic_id);
                return [
                    'topic_id' => (int) $row->topic_id,
                    'topic_name' => $topic?->topic_name ?? 'Curriculum topic',
                    'chapter_name' => $topic?->chapter?->name,
                    'course_name' => $topic?->chapter?->course?->name,
                    'accuracy' => round((float) $row->mastery_score, 1),
                    'questions_attempted' => (int) $row->total_questions,
                    'correct_answers' => (int) $row->correct_answers,
                ];
            });

        $today = Carbon::now(config('study_plan.timezone', 'Africa/Addis_Ababa'))->toDateString();
        $missed = $plan->tasks()
            ->where(function ($query) use ($today) {
                $query->where('status', 'missed')
                    ->orWhere(function ($due) use ($today) {
                        $due->whereIn('status', ['pending', 'in_progress'])
                            ->whereDate('scheduled_date', '<', $today);
                    });
            })
            ->count();

        $blueprint = Blueprint::where('department_id', $plan->department_id)
            ->where('is_active', true)
            ->orderByDesc('id')
            ->first();

        $courseWeights = [];
        if ($blueprint) {
            $courseWeights = BlueprintArea::where('blueprint_id', $blueprint->id)
                ->where('is_active', true)
                ->whereNotNull('course_id')
                ->get()
                ->groupBy('course_id')
                ->map(fn ($rows) => round((float) $rows->sum('weight_percentage'), 2))
                ->all();

            if (empty(array_filter($courseWeights))) {
                $legacyCourses = \App\Models\BlueprintCourse::whereHas('theme', fn ($query) =>
                    $query->where('blueprint_id', $blueprint->id)
                )->with('theme')->get();

                foreach ($legacyCourses as $row) {
                    $themeShare = max(0, (float) ($row->theme?->theme_share_percentage ?? 100));
                    $courseShare = max(0, (float) $row->weight_percentage);
                    $courseWeights[$row->course_id] = ($courseWeights[$row->course_id] ?? 0)
                        + round(($themeShare * $courseShare) / 100, 2);
                }
            }

            if (empty(array_filter($courseWeights))) {
                $legacyItems = \App\Models\BlueprintItem::where('blueprint_id', $blueprint->id)->get();
                foreach ($legacyItems as $item) {
                    $weight = $item->weight_percentage !== null
                        ? max(0, (float) $item->weight_percentage)
                        : max(0, (float) $item->question_count);
                    $courseWeights[$item->course_id] = ($courseWeights[$item->course_id] ?? 0) + $weight;
                }
            }
        }

        // Match the scheduler: every department course stays represented and
        // the displayed blueprint workload adds to 100%, including courses
        // that have not yet been mapped to explicit blueprint weights.
        $knownWeights = array_filter($courseWeights, fn ($weight) => (float) $weight > 0);
        $fallbackWeight = count($knownWeights) > 0
            ? array_sum($knownWeights) / count($knownWeights)
            : 1;

        foreach ($courseIds as $courseId) {
            if (!isset($courseWeights[$courseId]) || (float) $courseWeights[$courseId] <= 0) {
                $courseWeights[$courseId] = $fallbackWeight;
            }
        }

        $totalWeight = array_sum(array_map('floatval', $courseWeights));
        if ($totalWeight > 0) {
            foreach ($courseWeights as $courseId => $weight) {
                $courseWeights[$courseId] = round(((float) $weight / $totalWeight) * 100, 2);
            }
        }

        // Build a practice-readiness signal from measured topic performance.
        // This is intentionally not an exam-pass prediction: it reports the
        // student's current evidence, coverage and weighted practice accuracy.
        $courseReadiness = [];
        foreach ($topics->groupBy(fn ($topic) => (int) ($topic->chapter?->course_id ?? 0)) as $courseId => $courseTopics) {
            if (!$courseId) continue;
            $courseAssessed = $courseTopics->filter(fn ($topic) =>
                isset($performances[$topic->id]) && (int) $performances[$topic->id]->total_questions > 0
            );
            $courseReadiness[$courseId] = [
                'total_topics' => $courseTopics->count(),
                'assessed_topics' => $courseAssessed->count(),
                'average_mastery' => $courseAssessed->isNotEmpty()
                    ? round((float) $courseAssessed->avg(fn ($topic) => (float) $performances[$topic->id]->mastery_score), 1)
                    : null,
                'weight' => (float) ($courseWeights[$courseId] ?? 0),
            ];
        }

        $weightedMasteryTotal = 0.0;
        $assessedWeightTotal = 0.0;
        foreach ($courseReadiness as $course) {
            if ($course['average_mastery'] === null) continue;
            $weight = $course['weight'] > 0 ? $course['weight'] : 1.0;
            $weightedMasteryTotal += $course['average_mastery'] * $weight;
            $assessedWeightTotal += $weight;
        }

        $averageMastery = $assessedWeightTotal > 0
            ? round($weightedMasteryTotal / $assessedWeightTotal, 1)
            : null;
        $coveragePercentage = $topics->count() > 0
            ? round(($assessedTopics->count() / $topics->count()) * 100, 1)
            : 0.0;
        $minimumAssessedTopics = min($topics->count(), max(5, (int) ceil($topics->count() * 0.30)));
        $minimumQuestions = 30;
        $hasEnoughEvidence = $topics->count() > 0
            && $assessedTopics->count() >= $minimumAssessedTopics
            && $questionsAttempted >= $minimumQuestions;

        if (!$hasEnoughEvidence || $averageMastery === null) {
            $readiness = [
                'status' => 'insufficient_evidence',
                'label' => 'Building practice evidence',
                'score' => null,
                'coverage_percentage' => $coveragePercentage,
                'assessed_topics' => $assessedTopics->count(),
                'total_topics' => $topics->count(),
                'questions_attempted' => $questionsAttempted,
                'evidence_sufficient' => false,
                'minimum_questions_required' => $minimumQuestions,
                'minimum_assessed_topics_required' => $minimumAssessedTopics,
                'reason' => 'Complete more blueprint-aligned topic practice. A readiness signal requires at least 30 questions and evidence across a meaningful portion of the curriculum.',
            ];
        } else {
            $status = $averageMastery < 65
                ? 'needs_improvement'
                : ($averageMastery >= 80 && $coveragePercentage >= 60 ? 'strong_practice' : 'developing');
            $readiness = [
                'status' => $status,
                'label' => $status === 'strong_practice'
                    ? 'Strong practice performance'
                    : ($status === 'needs_improvement' ? 'More targeted practice needed' : 'Developing practice performance'),
                'score' => $averageMastery,
                'coverage_percentage' => $coveragePercentage,
                'assessed_topics' => $assessedTopics->count(),
                'total_topics' => $topics->count(),
                'questions_attempted' => $questionsAttempted,
                'evidence_sufficient' => true,
                'minimum_questions_required' => $minimumQuestions,
                'minimum_assessed_topics_required' => $minimumAssessedTopics,
                'reason' => 'This score summarizes measured topic practice, weighted by blueprint course importance. It is not a guaranteed exam result or pass probability.',
            ];
        }

        $mockExamInsights = $this->mockExamInsights($plan, $courseIds, $courseWeights);
        $learningPace = $this->learningPace($plan);
        $revisionInsights = $this->revisionInsights($plan);
        try {
            $learningEvidence = app(StudentLearningInsightsService::class)->getStudyPlanAdaptiveEvidence(
                (int) $plan->student_id,
                (int) $plan->id
            );
        } catch (\Throwable $exception) {
            \Log::warning('Study plan summary could not load canonical learning evidence.', [
                'study_plan_id' => $plan->id,
                'student_id' => $plan->student_id,
                'error' => $exception->getMessage(),
            ]);
            $learningEvidence = [
                'available' => false,
                'reason' => 'Canonical learning evidence is temporarily unavailable.',
                'bloom' => ['levels' => [], 'by_course' => []],
            ];
        }

        $bloomInsights = data_get($learningEvidence, 'bloom', ['by_level' => [], 'by_course' => []]);
        $nextActions = data_get($learningEvidence, 'next_actions', []);

        // The canonical learning-insights engine counts the latest graded
        // answer per distinct published question. Prefer it over legacy
        // StudentTopicPerformance aggregates whenever it is available.
        // Legacy aggregates can include repeated attempts and inflate evidence.
        if (!empty($learningEvidence['available'])) {
            $canonicalTopics = collect(data_get($learningEvidence, 'mastery.by_topic', []));
            $canonicalTopicsById = $canonicalTopics->keyBy('id');
            $topicsById = $topics->keyBy('id');
            $topicsByCourse = $topics->groupBy(
                fn ($topic) => (int) ($topic->chapter?->course_id ?? 0)
            );
            $canonicalAssessedTopics = $canonicalTopics->filter(
                fn ($row) => (int) ($row['attempted_questions'] ?? 0) >= 10
            );
            $canonicalWeakTopics = $canonicalAssessedTopics
                ->filter(fn ($row) => (float) ($row['accuracy_percentage'] ?? 100) < 65)
                ->sortBy('accuracy_percentage')
                ->values();

            $weakTopics = $canonicalWeakTopics->map(function ($row) use ($topicsById) {
                $topic = $topicsById->get((int) $row['id']);
                return [
                    'topic_id' => (int) $row['id'],
                    'topic_name' => $row['name'] ?? $topic?->topic_name ?? 'Curriculum topic',
                    'chapter_name' => $topic?->chapter?->name,
                    'course_name' => $topic?->chapter?->course?->name,
                    'accuracy' => round((float) ($row['accuracy_percentage'] ?? 0), 1),
                    'questions_attempted' => (int) ($row['attempted_questions'] ?? 0),
                    'correct_answers' => (int) ($row['correct_latest'] ?? 0),
                ];
            });

            $questionsAttempted = (int) data_get(
                $learningEvidence,
                'data_quality.distinct_questions_attempted',
                $questionsAttempted
            );
            $assessedTopics = $canonicalAssessedTopics;
            // Keep the curriculum denominator independent from question-bank
            // availability. A topic with no usable questions is still part of
            // the curriculum and must not disappear from coverage reporting.
            $topicsCount = $topics->count();
            $coveragePercentage = $topicsCount > 0
                ? round(($canonicalAssessedTopics->count() / $topicsCount) * 100, 1)
                : 0.0;

            $canonicalReadiness = data_get($learningEvidence, 'readiness', []);
            $readiness = array_merge($canonicalReadiness, [
                'assessed_topics' => $canonicalAssessedTopics->count(),
                'total_topics' => $topicsCount,
                'topic_assessment_coverage_percentage' => $coveragePercentage,
                'minimum_questions_required' => 10,
                'minimum_assessed_topics_required' => null,
                'reason' => $canonicalReadiness['reason'] ?? 'Blueprint-aligned evidence is not available.',
            ]);

            $courseBreakdown = collect(data_get($learningEvidence, 'readiness.course_breakdown', []))
                ->keyBy('course_id');
            $canonicalCourses = collect(data_get($learningEvidence, 'mastery.by_course', []));
            $courseReadiness = $canonicalCourses->mapWithKeys(function ($course) use ($courseBreakdown, $canonicalTopicsById, $topicsByCourse) {
                $courseId = (int) $course['id'];
                $breakdown = $courseBreakdown->get($courseId, []);
                $courseTopics = $topicsByCourse->get($courseId, collect());
                $assessedCourseTopics = $courseTopics->filter(function ($topic) use ($canonicalTopicsById) {
                    $evidence = $canonicalTopicsById->get((int) $topic->id);
                    return (int) ($evidence['attempted_questions'] ?? 0) >= 10;
                });

                return [$courseId => [
                    'total_topics' => $courseTopics->count(),
                    'assessed_topics' => $assessedCourseTopics->count(),
                    'average_mastery' => (int) ($course['attempted_questions'] ?? 0) >= 10
                        ? round((float) ($course['accuracy_percentage'] ?? 0), 1)
                        : null,
                    'weight' => (float) ($breakdown['weight_percentage'] ?? 0),
                    'attempted_questions' => (int) ($course['attempted_questions'] ?? 0),
                    'available_questions' => (int) ($course['available_questions'] ?? 0),
                    'evidence_status' => $breakdown['evidence_status'] ?? 'unavailable',
                ]];
            })->all();

            $courseWeights = $courseBreakdown->mapWithKeys(fn ($row, $courseId) => [
                (int) $courseId => (float) ($row['weight_percentage'] ?? 0),
            ])->all();
            $curriculumTopicCount = $topics->count();
        } else {
            $curriculumTopicCount = $topics->count();
        }

        return [
            'plan_id' => (int) $plan->id,
            'department_id' => (int) $plan->department_id,
            'curriculum_topics' => $curriculumTopicCount,
            'assessed_topics' => $assessedTopics->count(),
            'questions_attempted' => $questionsAttempted,
            'weak_topics' => $weakTopics,
            'weak_topic_count' => $weakTopics->count(),
            'missed_sessions' => $missed,
            'blueprint_course_weights' => $courseWeights,
            'course_readiness' => $courseReadiness,
            'mock_exam_insights' => $mockExamInsights,
            'learning_pace' => $learningPace,
            'revision_insights' => $revisionInsights,
            'readiness' => $readiness,
            'bloom_insights' => $bloomInsights,
            'next_actions' => $nextActions,
            'readiness_source' => !empty($learningEvidence['available']) ? 'canonical_distinct_question_evidence' : 'legacy_topic_performance_fallback',
            'learning_evidence' => $learningEvidence,
        ];
    }

    /**
     * Estimate the student's study pace only from completed, tracked sessions.
     * Active seconds are preferred; untracked task completion timestamps are
     * never treated as study duration.
     */
    private function learningPace(StudyPlan $plan): array
    {
        $rows = StudyPlanTask::query()
            ->where('study_plan_id', $plan->id)
            ->where('status', 'completed')
            ->whereNotNull('planned_minutes')
            ->where('planned_minutes', '>', 0)
            ->whereHas('studySessions', fn ($query) => $query
                ->where('user_id', $plan->student_id)
                ->where('status', 'completed')
                ->where('active_seconds', '>', 0))
            ->with(['studySessions' => fn ($query) => $query
                ->where('user_id', $plan->student_id)
                ->where('status', 'completed')
                ->where('active_seconds', '>', 0)])
            ->orderByDesc('completed_at')
            ->limit(60)
            ->get();

        $samples = $rows->map(function ($task) {
            $seconds = (int) $task->studySessions->sum('active_seconds');
            $actualMinutes = $seconds / 60;
            $plannedMinutes = (int) $task->baseline_planned_minutes ?: (int) $task->planned_minutes;
            $ratio = $plannedMinutes > 0 ? $actualMinutes / $plannedMinutes : null;
            if ($ratio === null || $actualMinutes < 2 || $ratio < 0.25 || $ratio > 4) {
                return null;
            }
            return [
                'task_type' => in_array($task->task_type, ['learn', 'practice', 'revision'], true) ? $task->task_type : 'other',
                'actual_minutes' => round($actualMinutes, 1),
                'planned_minutes' => $plannedMinutes,
                'ratio' => $ratio,
            ];
        })->filter()->values();

        $median = function ($values) {
            $values = collect($values)->sort()->values();
            $count = $values->count();
            if (!$count) return null;
            $middle = intdiv($count, 2);
            return $count % 2
                ? (float) $values[$middle]
                : (((float) $values[$middle - 1] + (float) $values[$middle]) / 2);
        };

        $count = $samples->count();
        $medianRatio = $median($samples->pluck('ratio'));
        $plannedBaseline = $samples->isNotEmpty()
            ? (int) round((float) $samples->avg('planned_minutes'))
            : null;
        $taskTypeEstimates = [];
        foreach (['learn', 'practice', 'revision'] as $type) {
            $typeSamples = $samples->where('task_type', $type);
            $typeCount = $typeSamples->count();
            $typeRatio = $median($typeSamples->pluck('ratio'));
            $typeBaseline = $typeSamples->isNotEmpty()
                ? (int) round((float) $typeSamples->avg('planned_minutes'))
                : null;
            $taskTypeEstimates[$type] = [
                'sample_count' => $typeCount,
                'median_time_ratio' => $typeRatio !== null ? round($typeRatio, 2) : null,
                'estimated_minutes_for_similar_task' => $typeCount >= 3 && $typeRatio !== null && $typeBaseline !== null
                    ? (int) max(5, round($typeBaseline * $typeRatio))
                    : null,
                'confidence' => $typeCount >= 8 ? 'higher' : ($typeCount >= 3 ? 'limited' : 'not_enough_data'),
            ];
        }

        $status = $count < 3 ? 'insufficient_evidence' : ($count < 8 ? 'early_estimate' : 'personalized');
        $estimatedMinutes = $medianRatio !== null && $plannedBaseline !== null
            ? (int) max(5, round($plannedBaseline * $medianRatio))
            : null;

        return [
            'status' => $status,
            'label' => $count >= 8 ? 'Personal study pace estimated' : ($count >= 3 ? 'Early pace estimate' : 'Learning your study pace'),
            'completed_sessions_measured' => $count,
            'median_time_ratio' => $medianRatio !== null ? round($medianRatio, 2) : null,
            'average_actual_minutes' => $samples->isNotEmpty() ? round((float) $samples->avg('actual_minutes'), 1) : null,
            'average_planned_minutes' => $plannedBaseline,
            'estimated_minutes_for_similar_task' => $count >= 3 ? $estimatedMinutes : null,
            'task_type_estimates' => $taskTypeEstimates,
            'confidence' => $count >= 8 ? 'higher' : ($count >= 3 ? 'limited' : 'not_enough_data'),
            'reason' => 'Uses heartbeat-measured active time from completed sessions. Learning, practice and revision are estimated separately only after at least three valid samples of that task type.',
        ];
    }

    /**
     * Recommend spaced review from dated, completed Study Coach quiz answers.
     * This is a transparent review schedule heuristic, not a clinical or
     * scientifically calibrated prediction of forgetting.
     */
    private function revisionInsights(StudyPlan $plan): array
    {
        $answers = StudyQuizAnswer::query()
            ->whereHas('quiz', fn ($quiz) => $quiz
                ->where('student_id', $plan->student_id)
                ->where('status', 'completed')
                ->whereHas('task', fn ($task) => $task->where('study_plan_id', $plan->id)))
            ->with([
                'quiz:id,student_id,study_plan_task_id,created_at,updated_at',
                'question:id,topic_id,sub_topic_id',
                'question.topic:id,topic_name,chapter_id',
                'question.subTopic:id,topic_id',
                'question.subTopic.topic:id,topic_name,chapter_id',
            ])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(1200)
            ->get();

        $topicAttempts = [];
        $seenAnswers = [];
        foreach ($answers as $answer) {
            $topic = $answer->question?->topic ?? $answer->question?->subTopic?->topic;
            if (!$topic) continue;
            $topicId = (int) $topic->id;
            $quizId = (int) $answer->study_quiz_id;
            $questionId = (int) $answer->question_id;
            // A retried submission can leave duplicate answer rows. Count each
            // question once per quiz and prefer the latest persisted answer.
            if (isset($seenAnswers[$quizId][$questionId])) continue;
            $seenAnswers[$quizId][$questionId] = true;
            $topicAttempts[$topicId][$quizId] ??= [
                'topic' => $topic,
                'quiz_id' => $quizId,
                'attempted_at' => $answer->quiz?->updated_at ?? $answer->created_at,
                'total' => 0,
                'correct' => 0,
            ];
            $topicAttempts[$topicId][$quizId]['total']++;
            if ($answer->is_correct) $topicAttempts[$topicId][$quizId]['correct']++;
        }

        $now = Carbon::now(config('study_plan.timezone', 'Africa/Addis_Ababa'));
        $recommendations = [];
        $dueCount = 0;
        foreach ($topicAttempts as $topicId => $attempts) {
            $attempts = collect($attempts)->sortByDesc(fn ($row) => $row['attempted_at'])->values();
            if ($attempts->isEmpty()) continue;
            $latest = $attempts->first();
            $latestAt = $latest['attempted_at'] ? Carbon::parse($latest['attempted_at'], $now->getTimezone()) : null;
            $daysSince = $latestAt ? max(0, (int) $latestAt->copy()->startOfDay()->diffInDays($now->copy()->startOfDay(), false)) : null;
            $latestAccuracy = $latest['total'] > 0 ? ($latest['correct'] / $latest['total']) * 100 : null;
            $totalQuestions = (int) $attempts->sum('total');
            $recent = $attempts->take(3);
            $recentTotal = (int) $recent->sum('total');
            $recentAccuracy = $recentTotal > 0 ? round(($recent->sum('correct') / $recentTotal) * 100, 1) : null;
            $previous = $attempts->slice(3, 3);
            $previousTotal = (int) $previous->sum('total');
            $previousAccuracy = $previousTotal > 0
                ? round(($previous->sum('correct') / $previousTotal) * 100, 1)
                : null;
            $accuracyChange = $recent->count() >= 3
                && $previous->count() >= 3
                && $recentTotal >= 10
                && $previousTotal >= 10
                && $recentAccuracy !== null
                && $previousAccuracy !== null
                    ? round($recentAccuracy - $previousAccuracy, 1)
                    : null;
            $accuracyTrend = $accuracyChange === null
                ? 'insufficient_evidence'
                : ($accuracyChange >= 3 ? 'improving' : ($accuracyChange <= -3 ? 'declining' : 'stable'));
            $intervalAccuracy = $recentAccuracy ?? $latestAccuracy;

            // Use the aggregate of up to three recent quizzes to reduce noise
            // from a single very small quiz. Weak topics get shorter intervals.
            $intervalDays = $intervalAccuracy === null ? 3 : (
                $intervalAccuracy < 60 ? 1 : (
                    $intervalAccuracy < 80 ? 3 : (
                        $intervalAccuracy < 90 ? 7 : 14
                    )
                )
            );
            $isDue = $daysSince !== null && $daysSince >= $intervalDays;
            $confidence = $attempts->count() >= 3 && $totalQuestions >= 10
                ? 'higher'
                : ($totalQuestions >= 5 ? 'limited' : 'not_enough_data');
            if ($isDue && $totalQuestions >= 5) $dueCount++;

            $topic = $latest['topic'];
            $recommendations[] = [
                'topic_id' => (int) $topicId,
                'topic_name' => $topic->topic_name ?? 'Curriculum topic',
                'attempt_count' => $attempts->count(),
                'questions_attempted' => $totalQuestions,
                'latest_accuracy' => round((float) $latestAccuracy, 1),
                'recent_accuracy' => $recentAccuracy,
                'previous_accuracy' => $previousAccuracy,
                'accuracy_change' => $accuracyChange,
                'accuracy_trend' => $accuracyTrend,
                'interval_accuracy' => $intervalAccuracy !== null ? round((float) $intervalAccuracy, 1) : null,
                'last_practiced_at' => $latestAt?->toISOString(),
                'days_since_practice' => $daysSince,
                'suggested_interval_days' => $intervalDays,
                'due' => $isDue && $totalQuestions >= 5,
                'confidence' => $confidence,
                'reason' => $intervalAccuracy < 60
                    ? 'Recent practice accuracy is low; revisit soon.'
                    : ($intervalAccuracy < 80
                        ? 'Revisit this topic after a short interval to strengthen recall.'
                        : 'Use spaced review to help retain this topic.'),
            ];
        }

        usort($recommendations, function ($a, $b) {
            if ($a['due'] !== $b['due']) return $a['due'] ? -1 : 1;
            if ($a['due'] && $b['due']) {
                if ($a['accuracy_trend'] !== $b['accuracy_trend']) {
                    if ($a['accuracy_trend'] === 'declining') return -1;
                    if ($b['accuracy_trend'] === 'declining') return 1;
                }
                if ($a['latest_accuracy'] !== $b['latest_accuracy']) {
                    return $a['latest_accuracy'] <=> $b['latest_accuracy'];
                }
            }
            return ($b['days_since_practice'] ?? -1) <=> ($a['days_since_practice'] ?? -1);
        });

        $measured = count($recommendations);
        return [
            'status' => $measured >= 5 ? 'measured' : ($measured > 0 ? 'building_evidence' : 'insufficient_evidence'),
            'label' => $dueCount > 0 ? $dueCount . ' topics ready for revision' : 'Revision schedule building',
            'topics_with_practice_evidence' => $measured,
            'topics_due' => $dueCount,
            'recommendations' => array_slice($recommendations, 0, 12),
            'method' => 'Review intervals are a transparent heuristic based on the accuracy across up to the three most recent completed topic quizzes: 1 day below 60%, 3 days below 80%, 7 days below 90%, and 14 days at 90% or above. A topic needs at least 5 answered questions before it is marked due.',
            'is_forgetting_prediction' => false,
        ];
    }

    /**
     * Summarize completed timed test-mode attempts for this student's
     * department. Real-exam categories and unfinished attempts are excluded.
     * Scores are evidence from practice tests, not a pass prediction.
     */
    private function mockExamInsights(StudyPlan $plan, $courseIds, array $courseWeights): array
    {
        if ($plan->purpose !== 'exit_exam') {
            return [
                'status' => 'not_applicable',
                'label' => 'Exit Exam practice analysis only',
                'attempt_count' => 0,
                'average_score' => null,
                'latest_score' => null,
                'score_trend' => 'not_available',
                'score_change' => null,
                'timed_attempts' => 0,
                'time_limit_adherence_percentage' => null,
                'average_time_used_percentage' => null,
                'course_performance' => [],
                'recent_attempts' => [],
                'reason' => 'Timed mock exam analysis is currently designed for Exit Exam study plans.',
            ];
        }

        $attempts = ExamAttempt::query()
            ->with(['exam.category', 'exam.course'])
            ->where('user_id', $plan->student_id)
            ->where('status', 'completed')
            ->where('mode', 'test')
            ->whereHas('exam', function ($query) use ($plan, $courseIds) {
                $query->where(function ($scope) use ($plan, $courseIds) {
                    $scope->where('department_id', $plan->department_id);
                    if ($courseIds->isNotEmpty()) {
                        $scope->orWhereIn('course_id', $courseIds->all());
                    }
                })->where(function ($category) {
                    $category->whereDoesntHave('category')
                        ->orWhereHas('category', fn ($real) => $real->where('is_real_exam', false));
                });
            })
            ->orderByDesc('completed_at')
            ->orderByDesc('end_time')
            ->limit(12)
            ->get()
            ->filter(fn ($attempt) => $attempt->exam !== null)
            ->values();

        if ($attempts->isEmpty()) {
            return [
                'status' => 'insufficient_evidence',
                'label' => 'No completed mock exams yet',
                'attempt_count' => 0,
                'average_score' => null,
                'latest_score' => null,
                'score_trend' => 'not_available',
                'score_change' => null,
                'timed_attempts' => 0,
                'time_limit_adherence_percentage' => null,
                'average_time_used_percentage' => null,
                'course_performance' => [],
                'recent_attempts' => [],
                'reason' => 'Complete a timed practice test in Test mode to start building examination-condition evidence.',
            ];
        }

        $scores = $attempts->map(fn ($attempt) => (float) ($attempt->score ?? 0))->values();
        $averageScore = round((float) $scores->avg(), 1);
        $latestScore = round((float) $scores->first(), 1);
        $recentScores = $scores->take(3);
        $previousScores = $scores->slice(3, 3);
        $scoreChange = $previousScores->count() === 3
            ? round((float) $recentScores->avg() - (float) $previousScores->avg(), 1)
            : null;
        $scoreTrend = $scoreChange === null
            ? 'not_available'
            : ($scoreChange >= 3 ? 'improving' : ($scoreChange <= -3 ? 'declining' : 'stable'));

        $timed = $attempts->map(function ($attempt) {
            $durationSeconds = (int) ($attempt->exam?->getDurationSeconds() ?? 0);
            $actualSeconds = (int) ($attempt->time_taken ?? 0);
            if ($actualSeconds <= 0 && $attempt->start_time && $attempt->end_time) {
                $actualSeconds = max(0, $attempt->start_time->diffInSeconds($attempt->end_time));
            }
            return [
                'attempt' => $attempt,
                'duration_seconds' => $durationSeconds,
                'actual_seconds' => $actualSeconds,
                'measured' => $durationSeconds > 0 && $actualSeconds > 0,
            ];
        });
        $measured = $timed->filter(fn ($row) => $row['measured']);
        $withinLimit = $measured->filter(fn ($row) => $row['actual_seconds'] <= $row['duration_seconds'])->count();
        $adherence = $measured->isNotEmpty()
            ? round(($withinLimit / $measured->count()) * 100, 1)
            : null;
        $timeUsed = $measured->isNotEmpty()
            ? round((float) $measured->avg(fn ($row) => ($row['actual_seconds'] / $row['duration_seconds']) * 100), 1)
            : null;

        $coursePerformance = [];
        foreach ($attempts->groupBy(fn ($attempt) => (int) ($attempt->exam?->course_id ?? 0)) as $courseId => $courseAttempts) {
            if (!$courseId) continue;
            $coursePerformance[$courseId] = [
                'course_name' => $courseAttempts->first()->exam?->course?->name ?? 'Course',
                'attempt_count' => $courseAttempts->count(),
                'average_score' => round((float) $courseAttempts->avg(fn ($attempt) => (float) ($attempt->score ?? 0)), 1),
                'blueprint_weight' => (float) ($courseWeights[$courseId] ?? 0),
            ];
        }

        return [
            'status' => $attempts->count() >= 3 ? 'measured' : 'building_evidence',
            'label' => $attempts->count() >= 3 ? 'Timed practice evidence available' : 'Building timed practice evidence',
            'attempt_count' => $attempts->count(),
            'average_score' => $averageScore,
            'latest_score' => $latestScore,
            'score_trend' => $scoreTrend,
            'score_change' => $scoreChange,
            'timed_attempts' => $measured->count(),
            'time_limit_adherence_percentage' => $adherence,
            'average_time_used_percentage' => $timeUsed,
            'course_performance' => $coursePerformance,
            'recent_attempts' => $attempts->take(5)->map(function ($attempt) use ($timed) {
                $timing = $timed->first(fn ($row) => (int) $row['attempt']->id === (int) $attempt->id);
                return [
                    'attempt_id' => (int) $attempt->id,
                    'exam_title' => $attempt->exam?->exam_title ?? 'Practice test',
                    'course_name' => $attempt->exam?->course?->name,
                    'score' => round((float) ($attempt->score ?? 0), 1),
                    'completed_at' => optional($attempt->completed_at ?? $attempt->end_time)->toISOString(),
                    'time_taken_seconds' => $timing['actual_seconds'] ?? null,
                    'time_limit_seconds' => $timing['duration_seconds'] ?? null,
                    'within_time_limit' => $timing && $timing['measured'] ? $timing['actual_seconds'] <= $timing['duration_seconds'] : null,
                ];
            })->values()->all(),
            'reason' => 'Based on completed Test-mode attempts in your department. Timing is measured only where both the exam limit and actual duration are available. This is not a guaranteed exam result.',
        ];
    }

    /**
     * Reschedule unfinished sessions, mark overdue sessions as missed, and
     * insert targeted revision sessions for sufficiently evidenced weak topics.
     */
    public function replan(StudyPlan $plan): array
    {
        $timezone = config('study_plan.timezone', 'Africa/Addis_Ababa');
        $today = Carbon::now($timezone)->startOfDay();
        $availabilities = $plan->availabilities()->get();

        if ($availabilities->isEmpty()) {
            return ['success' => false, 'message' => 'Add at least one study day and time before replanning.'];
        }

        $end = $plan->exam_date
            ? Carbon::parse($plan->exam_date->format('Y-m-d'), $timezone)->startOfDay()->subDay()
            : $today->copy()->addDays(30);

        if ($end->lt($today)) {
            return ['success' => false, 'message' => 'The exam date has passed. Update the exam date before replanning.'];
        }

        $availabilityByDay = $availabilities->groupBy('day_of_week');
        $slots = [];
        $now = Carbon::now($timezone);
        $date = $today->copy();
        while ($date->lte($end)) {
            $intervals = [];
            foreach (($availabilityByDay[$date->dayOfWeek] ?? collect()) as $availability) {
                $slotStart = Carbon::parse($date->toDateString() . ' ' . $availability->start_time, $timezone);
                $slotEnd = Carbon::parse($date->toDateString() . ' ' . $availability->end_time, $timezone);

                // On the current local date, do not put a missed session into
                // a time window that has already ended.
                if ($date->isSameDay($now)) {
                    if ($slotEnd->lte($now)) continue;
                    if ($slotStart->lt($now)) $slotStart = $now->copy();
                }

                if ($slotEnd->gt($slotStart)) {
                    $intervals[] = [$slotStart, $slotEnd];
                }
            }

            // Merge overlapping windows before scheduling so duplicate or
            // overlapping availability records cannot create double-booked time.
            usort($intervals, fn ($a, $b) => $a[0]->getTimestamp() <=> $b[0]->getTimestamp());
            $mergedStart = null;
            $mergedEnd = null;
            foreach ($intervals as [$slotStart, $slotEnd]) {
                if ($mergedStart === null) {
                    $mergedStart = $slotStart;
                    $mergedEnd = $slotEnd;
                    continue;
                }
                if ($slotStart->lte($mergedEnd)) {
                    if ($slotEnd->gt($mergedEnd)) $mergedEnd = $slotEnd;
                    continue;
                }
                $slots[] = [
                    'date' => $date->toDateString(),
                    'start_time' => $mergedStart->format('H:i:s'),
                    'end_time' => $mergedEnd->format('H:i:s'),
                ];
                $mergedStart = $slotStart;
                $mergedEnd = $slotEnd;
            }
            if ($mergedStart !== null) {
                $slots[] = [
                    'date' => $date->toDateString(),
                    'start_time' => $mergedStart->format('H:i:s'),
                    'end_time' => $mergedEnd->format('H:i:s'),
                ];
            }

            $date->addDay();
        }

        if (empty($slots)) {
            return ['success' => false, 'message' => 'There are no available study sessions before the exam date.'];
        }

        $learningPace = $this->learningPace($plan);
        $paceByType = $learningPace['task_type_estimates'] ?? [];
        $revisionInsights = $this->revisionInsights($plan);

        // Replanning is an explicit student action, so it is the right time to
        // load the richer canonical answer evidence. Keep the legacy adaptive
        // signals as a fallback if this read-only analysis is unavailable.
        try {
            $learningInsights = app(StudentLearningInsightsService::class)->getStudyPlanAdaptiveEvidence(
                (int) $plan->student_id,
                (int) $plan->id
            );
        } catch (\Throwable $exception) {
            \Log::warning('Study plan replan could not load canonical learning insights.', [
                'study_plan_id' => $plan->id,
                'student_id' => $plan->student_id,
                'error' => $exception->getMessage(),
            ]);
            $learningInsights = [];
        }

        return DB::transaction(function () use ($plan, $today, $timezone, $slots, $paceByType, $revisionInsights, $learningInsights) {
            $slotCount = count($slots);
            $overdue = $plan->tasks()
                ->whereIn('status', ['pending', 'in_progress'])
                ->whereDate('scheduled_date', '<', $today->toDateString())
                ->update(['status' => 'missed', 'updated_at' => now()]);

            $courseIds = $plan->targets()
                ->where('target_type', 'course')
                ->pluck('course_id')
                ->filter()
                ->unique()
                ->values();

            if ($courseIds->isEmpty()) {
                $courseIds = Course::whereHas('departments', fn ($query) =>
                    $query->where('departments.id', $plan->department_id)
                )->pluck('courses.id');
            }

            $topicIds = Topic::where('is_active', true)
                ->whereHas('chapter', fn ($query) => $query->whereIn('course_id', $courseIds))
                ->pluck('id');

            $weakPerformance = StudentTopicPerformance::where('student_id', $plan->student_id)
                ->whereIn('topic_id', $topicIds)
                ->where('total_questions', '>=', 5)
                ->where('mastery_score', '<', 65)
                ->orderBy('mastery_score')
                ->limit(12)
                ->get();

            $revisionAdded = 0;
            // StudentTopicPerformance is a legacy aggregate that can count
            // repeated questions more than once. Use it only as a fallback
            // when canonical distinct-question evidence could not be loaded.
            if (empty($learningInsights['available'])) {
                foreach ($weakPerformance as $performance) {
                    $target = $plan->targets()
                        ->where('target_type', 'topic')
                        ->where('topic_id', $performance->topic_id)
                        ->first();

                    if (!$target) {
                        $target = $plan->targets()->create([
                            'target_type' => 'topic',
                            'topic_id' => $performance->topic_id,
                        ]);
                    }

                    $hasOpenRevision = $plan->tasks()
                        ->where('study_plan_target_id', $target->id)
                        ->where('task_type', 'revision')
                        ->whereIn('status', ['pending', 'in_progress', 'missed'])
                        ->exists();

                    if ($hasOpenRevision) {
                        continue;
                    }

                    $topic = Topic::with('chapter.course')->find($performance->topic_id);
                    if (!$topic) {
                        continue;
                    }

                    $weight = $plan->tasks()
                        ->whereHas('target', fn ($query) => $query->where('topic_id', $topic->id))
                        ->max('blueprint_weight');

                    StudyPlanTask::create([
                        'study_plan_id' => $plan->id,
                        'study_plan_target_id' => $target->id,
                        'title' => 'Targeted revision: ' . $topic->topic_name,
                        'description' => 'Measured accuracy is ' . round((float) $performance->mastery_score, 1)
                            . '% after ' . (int) $performance->total_questions
                            . ' questions. Review the linked resources, then complete another topic question set.',
                        'task_type' => 'revision',
                        'blueprint_weight' => $weight,
                        'scheduled_date' => $today->toDateString(),
                        'start_time' => '08:00',
                        'end_time' => '08:30',
                        'planned_minutes' => 30,
                        'status' => 'pending',
                        'sort_order' => 1,
                    ]);
                    $revisionAdded++;
                }
            }

            // Add due spaced-review tasks from dated topic quiz evidence.
            foreach (($revisionInsights['recommendations'] ?? []) as $recommendation) {
                if (empty($recommendation['due']) || (int) ($recommendation['questions_attempted'] ?? 0) < 5) {
                    continue;
                }
                $topicId = (int) ($recommendation['topic_id'] ?? 0);
                if (!$topicId) continue;

                $target = $plan->targets()
                    ->where('target_type', 'topic')
                    ->where('topic_id', $topicId)
                    ->first();
                if (!$target) {
                    $target = $plan->targets()->create([
                        'target_type' => 'topic',
                        'topic_id' => $topicId,
                    ]);
                }

                $hasOpenRevision = $plan->tasks()
                    ->where('study_plan_target_id', $target->id)
                    ->where('task_type', 'revision')
                    ->whereIn('status', ['pending', 'in_progress', 'missed', 'unscheduled'])
                    ->exists();
                if ($hasOpenRevision) continue;

                $topic = Topic::with('chapter.course')->find($topicId);
                if (!$topic) continue;
                $weight = $plan->tasks()
                    ->whereHas('target', fn ($query) => $query->where('topic_id', $topicId))
                    ->max('blueprint_weight');

                StudyPlanTask::create([
                    'study_plan_id' => $plan->id,
                    'study_plan_target_id' => $target->id,
                    'title' => 'Spaced revision: ' . $topic->topic_name,
                    'description' => 'Your latest completed topic practice was '
                        . round((float) ($recommendation['latest_accuracy'] ?? 0), 1)
                        . '% accurate. It has reached its suggested '
                        . (int) ($recommendation['suggested_interval_days'] ?? 0)
                        . '-day review interval. Revisit the material and complete a fresh question set.',
                    'task_type' => 'revision',
                    'blueprint_weight' => $weight,
                    'scheduled_date' => $today->toDateString(),
                    'start_time' => '08:00',
                    'end_time' => '08:30',
                    'planned_minutes' => 30,
                    'status' => 'pending',
                    'sort_order' => 1,
                ]);
                $revisionAdded++;
            }

            // Add revision sessions for confirmed topic/subtopic learning gaps
            // from the canonical, distinct-question evidence engine. This is
            // separate from the older StudentTopicPerformance fallback above.
            $learningGapTasksAdded = 0;
            $learningGapRows = collect(data_get($learningInsights, 'learning_gaps.gaps', []))
                ->filter(fn ($gap) => in_array($gap['status'] ?? null, ['found', 'practising'], true))
                ->take(10);

            foreach ($learningGapRows as $gap) {
                $objectiveType = $gap['objective_type'] ?? null;
                $objectiveId = (int) ($gap['objective_id'] ?? 0);
                if (!$objectiveId || !in_array($objectiveType, ['topic', 'subtopic'], true)) {
                    continue;
                }

                $topicId = $objectiveType === 'topic'
                    ? $objectiveId
                    : (int) (SubTopic::query()->whereKey($objectiveId)->value('topic_id') ?? 0);
                if (!$topicId || !$topicIds->contains($topicId)) {
                    continue;
                }
                $topic = Topic::with('chapter.course')->find($topicId);
                if (!$topic) {
                    continue;
                }

                $targetType = $objectiveType === 'subtopic' ? 'sub_topic' : 'topic';
                $targetColumn = $objectiveType === 'subtopic' ? 'sub_topic_id' : 'topic_id';
                $target = $plan->targets()
                    ->where('target_type', $targetType)
                    ->where($targetColumn, $objectiveId)
                    ->first();

                if (!$target) {
                    $target = $plan->targets()->create([
                        'target_type' => $targetType,
                        $targetColumn => $objectiveId,
                    ]);
                }

                $hasOpenRevision = $plan->tasks()
                    ->where('study_plan_target_id', $target->id)
                    ->where('task_type', 'revision')
                    ->whereIn('status', ['pending', 'in_progress', 'missed', 'unscheduled'])
                    ->exists();
                if ($hasOpenRevision) {
                    continue;
                }

                $detectionCount = (int) data_get($gap, 'evidence.detection_questions', 0);
                $detectionAccuracy = data_get($gap, 'evidence.detection_accuracy_percentage');
                $gapName = (string) ($gap['objective_name'] ?? $topic->topic_name);
                $weight = $plan->tasks()
                    ->whereHas('target', fn ($query) => $query->where('topic_id', $topicId))
                    ->max('blueprint_weight');

                StudyPlanTask::create([
                    'study_plan_id' => $plan->id,
                    'study_plan_target_id' => $target->id,
                    'title' => 'Close learning gap: ' . $gapName,
                    'description' => 'Ofijan identified a learning gap from '
                        . $detectionCount . ' distinct graded question versions'
                        . ($detectionAccuracy !== null ? ' with ' . round((float) $detectionAccuracy, 1) . '% accuracy' : '')
                        . '. Review the linked material, then complete a fresh question set for this exact curriculum area.',
                    'task_type' => 'revision',
                    'blueprint_weight' => $weight,
                    'scheduled_date' => $today->toDateString(),
                    'start_time' => '08:00',
                    'end_time' => '08:30',
                    'planned_minutes' => 30,
                    'status' => 'pending',
                    'sort_order' => 1,
                ]);
                $learningGapTasksAdded++;
            }

            $tasks = $plan->tasks()
                ->whereIn('status', ['pending', 'in_progress', 'missed', 'unscheduled'])
                ->with(['target.topic.chapter', 'target.subTopic.topic.chapter'])
                ->get();

            $masteryByTopic = StudentTopicPerformance::where('student_id', $plan->student_id)
                ->whereIn('topic_id', $topicIds)
                ->get()
                ->keyBy('topic_id');

            // Use the student's recent timed-test results as a course-level
            // priority signal. Courses with weaker mock performance are moved
            // ahead when topic-level mastery evidence is otherwise comparable.
            $mockCourseScores = ExamAttempt::query()
                ->with('exam')
                ->where('user_id', $plan->student_id)
                ->where('status', 'completed')
                ->where('mode', 'test')
                ->whereHas('exam', function ($query) use ($plan, $courseIds) {
                    $query->where(function ($scope) use ($plan, $courseIds) {
                        $scope->where('department_id', $plan->department_id);
                        if ($courseIds->isNotEmpty()) {
                            $scope->orWhereIn('course_id', $courseIds->all());
                        }
                    })->where(function ($category) {
                        $category->whereDoesntHave('category')
                            ->orWhereHas('category', fn ($real) => $real->where('is_real_exam', false));
                    });
                })
                ->orderByDesc('completed_at')
                ->limit(12)
                ->get()
                ->groupBy(fn ($attempt) => (int) ($attempt->exam?->course_id ?? 0))
                ->map(fn ($rows) => (float) $rows->avg(fn ($attempt) => (float) ($attempt->score ?? 0)))
                ->all();

            $revisionPriorityByTopic = collect($revisionInsights['recommendations'] ?? [])
                ->filter(fn ($row) => !empty($row['due']))
                ->keyBy('topic_id');
            $canonicalTopicMastery = collect(data_get($learningInsights, 'mastery.by_topic', []))->keyBy('id');
            $canonicalSubtopicMastery = collect(data_get($learningInsights, 'mastery.by_subtopic', []))->keyBy('id');
            $learningGapPriorityByObjective = collect(data_get($learningInsights, 'learning_gaps.gaps', []))
                ->filter(fn ($gap) => in_array($gap['status'] ?? null, ['found', 'practising'], true))
                ->keyBy(fn ($gap) => ($gap['objective_type'] ?? 'topic') . ':' . (int) ($gap['objective_id'] ?? 0));
            $planPriorityByTask = collect(data_get($learningInsights, 'study_plan.plan_reorder', []))
                ->keyBy('task_id');
            $hasCanonicalEvidence = !empty($learningInsights['available']);

            // Bloom performance is a course-level tie-breaker. It never adds
            // extra readiness points or overrides a measured curriculum gap.
            $bloomByCourse = collect(data_get($learningInsights, 'bloom.by_course', []))
                ->keyBy('course_id');

            $taskRows = $tasks->all();
            usort($taskRows, function ($a, $b) use ($masteryByTopic, $mockCourseScores, $revisionPriorityByTopic, $canonicalTopicMastery, $canonicalSubtopicMastery, $learningGapPriorityByObjective, $planPriorityByTask, $hasCanonicalEvidence, $bloomByCourse) {
                $missedA = $a->status === 'missed' ? 1 : 0;
                $missedB = $b->status === 'missed' ? 1 : 0;
                if ($missedA !== $missedB) return $missedB <=> $missedA;

                $topicIdA = $a->target?->topic_id ?? $a->target?->subTopic?->topic_id;
                $topicIdB = $b->target?->topic_id ?? $b->target?->subTopic?->topic_id;
                $revisionDueA = $topicIdA && isset($revisionPriorityByTopic[$topicIdA]) ? 1 : 0;
                $revisionDueB = $topicIdB && isset($revisionPriorityByTopic[$topicIdB]) ? 1 : 0;
                $gapKeyA = ($a->target?->sub_topic_id ? 'subtopic:' . (int) $a->target->sub_topic_id : 'topic:' . (int) ($topicIdA ?? 0));
                $gapKeyB = ($b->target?->sub_topic_id ? 'subtopic:' . (int) $b->target->sub_topic_id : 'topic:' . (int) ($topicIdB ?? 0));
                $gapPriorityA = isset($learningGapPriorityByObjective[$gapKeyA]) ? 1 : 0;
                $gapPriorityB = isset($learningGapPriorityByObjective[$gapKeyB]) ? 1 : 0;
                if ($gapPriorityA !== $gapPriorityB) return $gapPriorityB <=> $gapPriorityA;
                if ($revisionDueA !== $revisionDueB) return $revisionDueB <=> $revisionDueA;
                if ($revisionDueA && $revisionDueB) {
                    $trendA = $revisionPriorityByTopic[$topicIdA]['accuracy_trend'] ?? 'stable';
                    $trendB = $revisionPriorityByTopic[$topicIdB]['accuracy_trend'] ?? 'stable';
                    if ($trendA !== $trendB) {
                        if ($trendA === 'declining') return -1;
                        if ($trendB === 'declining') return 1;
                    }
                    $accuracyA = (float) $revisionPriorityByTopic[$topicIdA]['latest_accuracy'];
                    $accuracyB = (float) $revisionPriorityByTopic[$topicIdB]['latest_accuracy'];
                    if (abs($accuracyA - $accuracyB) > 0.0001) return $accuracyA <=> $accuracyB;
                }
                $priorityA = $planPriorityByTask->get((int) $a->id)['priority_score'] ?? null;
                $priorityB = $planPriorityByTask->get((int) $b->id)['priority_score'] ?? null;
                if (is_numeric($priorityA) && is_numeric($priorityB) && abs((float) $priorityA - (float) $priorityB) > 0.0001) {
                    return (float) $priorityB <=> (float) $priorityA;
                }
                if (is_numeric($priorityA) && !is_numeric($priorityB)) return -1;
                if (!is_numeric($priorityA) && is_numeric($priorityB)) return 1;

                $subtopicIdA = (int) ($a->target?->sub_topic_id ?? 0);
                $subtopicIdB = (int) ($b->target?->sub_topic_id ?? 0);
                $canonicalA = $subtopicIdA ? $canonicalSubtopicMastery->get($subtopicIdA) : null;
                $canonicalB = $subtopicIdB ? $canonicalSubtopicMastery->get($subtopicIdB) : null;
                $canonicalA = $canonicalA && (int) ($canonicalA['attempted_questions'] ?? 0) >= 10
                    ? $canonicalA
                    : ($topicIdA ? $canonicalTopicMastery->get($topicIdA) : null);
                $canonicalB = $canonicalB && (int) ($canonicalB['attempted_questions'] ?? 0) >= 10
                    ? $canonicalB
                    : ($topicIdB ? $canonicalTopicMastery->get($topicIdB) : null);
                $masteryA = $canonicalA && (int) ($canonicalA['attempted_questions'] ?? 0) >= 10
                    ? (float) ($canonicalA['accuracy_percentage'] ?? 100)
                    : ($hasCanonicalEvidence
                        ? null
                        : ($topicIdA && isset($masteryByTopic[$topicIdA]) ? (float) $masteryByTopic[$topicIdA]->mastery_score : null));
                $masteryB = $canonicalB && (int) ($canonicalB['attempted_questions'] ?? 0) >= 10
                    ? (float) ($canonicalB['accuracy_percentage'] ?? 100)
                    : ($hasCanonicalEvidence
                        ? null
                        : ($topicIdB && isset($masteryByTopic[$topicIdB]) ? (float) $masteryByTopic[$topicIdB]->mastery_score : null));
                // Unknown/under-sampled topics are not labelled weak.
                $weaknessA = $masteryA !== null && $masteryA < 65 ? $masteryA : 100;
                $weaknessB = $masteryB !== null && $masteryB < 65 ? $masteryB : 100;

                if (abs($weaknessA - $weaknessB) > 0.0001) {
                    return $weaknessA <=> $weaknessB;
                }

                $courseIdA = $a->target?->course_id
                    ?? $a->target?->topic?->chapter?->course_id
                    ?? $a->target?->subTopic?->topic?->chapter?->course_id;
                $courseIdB = $b->target?->course_id
                    ?? $b->target?->topic?->chapter?->course_id
                    ?? $b->target?->subTopic?->topic?->chapter?->course_id;

                $bloomAccuracy = function ($courseId) use ($bloomByCourse) {
                    $course = $courseId ? $bloomByCourse->get((int) $courseId) : null;
                    $eligible = collect($course['levels'] ?? [])
                        ->filter(fn ($level) => (int) ($level['attempted_questions'] ?? 0) >= 10);
                    return $eligible->isNotEmpty()
                        ? (float) $eligible->min('accuracy_percentage')
                        : null;
                };
                $bloomA = $bloomAccuracy($courseIdA);
                $bloomB = $bloomAccuracy($courseIdB);
                if ($bloomA !== null && $bloomB !== null && abs($bloomA - $bloomB) > 0.0001) {
                    return $bloomA <=> $bloomB;
                }
                if ($bloomA !== null && $bloomB === null) return -1;
                if ($bloomA === null && $bloomB !== null) return 1;
                $courseScoreA = $courseIdA && isset($mockCourseScores[$courseIdA])
                    ? (float) $mockCourseScores[$courseIdA]
                    : null;
                $courseScoreB = $courseIdB && isset($mockCourseScores[$courseIdB])
                    ? (float) $mockCourseScores[$courseIdB]
                    : null;

                if ($courseScoreA !== null && $courseScoreB !== null && abs($courseScoreA - $courseScoreB) > 0.0001) {
                    return $courseScoreA <=> $courseScoreB;
                }
                if ($courseScoreA !== null && $courseScoreB === null) return -1;
                if ($courseScoreA === null && $courseScoreB !== null) return 1;

                $weightA = (float) ($a->blueprint_weight ?? 0);
                $weightB = (float) ($b->blueprint_weight ?? 0);
                if (abs($weightA - $weightB) > 0.0001) {
                    return $weightB <=> $weightA;
                }

                return strcmp((string) $a->scheduled_date, (string) $b->scheduled_date);
            });
            $tasks = collect($taskRows);

            // Pack multiple sessions sequentially into each saved availability
            // window. Keep the full measured/planned duration, add a ten-minute
            // break between tasks, and never overlap or silently compress work.
            $orderedTasks = $tasks->values();
            $rescheduled = 0;
            $unplacedTasks = 0;
            $slotCursor = 0;
            $cursorStart = null;
            $cursorEnd = null;
            $slotOrders = array_fill(0, $slotCount, 0);

            foreach ($orderedTasks as $task) {
                $baselineMinutes = max(1, (int) ($task->baseline_planned_minutes ?: $task->planned_minutes ?: 30));
                $taskType = in_array($task->task_type, ['learn', 'practice', 'revision'], true) ? $task->task_type : null;
                $typeEstimate = $taskType ? ($paceByType[$taskType] ?? null) : null;
                $timeRatio = ($typeEstimate && ($typeEstimate['sample_count'] ?? 0) >= 3 && is_numeric($typeEstimate['median_time_ratio'] ?? null))
                    ? max(0.75, min(1.5, (float) $typeEstimate['median_time_ratio']))
                    : 1.0;
                $plannedMinutes = max(5, (int) round($baselineMinutes * $timeRatio));

                $slot = null;
                $slotIndex = null;
                $start = null;
                $taskEnd = null;

                while ($slotCursor < $slotCount) {
                    if ($cursorStart === null || $cursorEnd === null) {
                        $candidate = $slots[$slotCursor];
                        $cursorStart = Carbon::parse($candidate['date'] . ' ' . $candidate['start_time'], $timezone);
                        $cursorEnd = Carbon::parse($candidate['date'] . ' ' . $candidate['end_time'], $timezone);
                    }

                    if ($cursorStart->gte($cursorEnd)) {
                        $slotCursor++;
                        $cursorStart = null;
                        $cursorEnd = null;
                        continue;
                    }

                    $availableMinutes = (int) floor(($cursorEnd->getTimestamp() - $cursorStart->getTimestamp()) / 60);
                    if ($plannedMinutes <= $availableMinutes) {
                        $slot = $slots[$slotCursor];
                        $slotIndex = $slotCursor;
                        $start = $cursorStart->copy();
                        $taskEnd = $start->copy()->addMinutes($plannedMinutes);
                        break;
                    }

                    $slotCursor++;
                    $cursorStart = null;
                    $cursorEnd = null;
                }

                if ($slot === null || $slotIndex === null || $start === null || $taskEnd === null) {
                    // This task is not overdue; it simply cannot fit into the
                    // student's remaining availability. Keep that distinction
                    // visible and remove stale calendar coordinates.
                    // The legacy schema requires calendar columns to remain
                    // non-null. The unscheduled status is authoritative; the
                    // student UI excludes it from calendar views and displays
                    // it in the dedicated unscheduled-work list.
                    $task->status = 'unscheduled';
                    $task->save();
                    $unplacedTasks++;
                    continue;
                }

                $slotOrders[$slotIndex]++;
                $task->scheduled_date = $slot['date'];
                $task->start_time = $start->format('H:i:s');
                $task->end_time = $taskEnd->format('H:i:s');
                $task->planned_minutes = $plannedMinutes;
                $task->status = 'pending';
                $task->completed_at = null;
                $task->sort_order = $slotOrders[$slotIndex];
                $task->save();

                $rescheduled++;
                $cursorStart = $taskEnd->copy()->addMinutes(10);
            }

            return [
                'success' => true,
                'message' => $unplacedTasks > 0
                    ? "{$rescheduled} sessions were rescheduled. {$unplacedTasks} sessions remain unscheduled because your saved availability does not yet have enough future time slots."
                    : (($revisionAdded + $learningGapTasksAdded) > 0
                        ? "{$rescheduled} sessions were reorganized, {$revisionAdded} weak/review revision tasks and {$learningGapTasksAdded} confirmed learning-gap tasks were added."
                        : 'Your remaining study sessions have been reorganized around your available time and measured learning evidence.'),
                'overdue_marked_missed' => (int) $overdue,
                'revision_tasks_added' => $revisionAdded,
                'learning_gap_tasks_added' => $learningGapTasksAdded,
                'rescheduled_tasks' => $rescheduled,
                'unplaced_tasks' => $unplacedTasks,
                'weak_topics_found' => $weakPerformance->count(),
            ];
        });
    }
}
