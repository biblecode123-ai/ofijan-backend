<?php

namespace App\Http\Controllers\Api\V1\Student;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\TeacherStudent;
use App\Services\Performance\ValidPerformanceAnswers;
use App\Services\StudentPerformanceService;
use App\Services\StudentDepartmentQuestionBankScope;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class StudentPerformanceController extends BaseController
{
    private StudentPerformanceService $performanceService;
    private StudentDepartmentQuestionBankScope $departmentScope;

    public function __construct(
        StudentPerformanceService $performanceService,
        StudentDepartmentQuestionBankScope $departmentScope
    ) {
        $this->performanceService = $performanceService;
        $this->departmentScope = $departmentScope;
    }

    /**
     * GET /api/v1/student/performance/overview
     * Aggregated performance payload consumed by the student Performance page.
     */
    public function getPerformanceOverview(): JsonResponse
    {
        $user = Auth::user();
        if (!$user) {
            return $this->unauthorizedResponse();
        }

        try {
            $studentId = (int) $user->id;
            $departmentId = $user->department_id ? (int) $user->department_id : null;
            $departmentScopeQuery = $departmentId
                ? $this->departmentScope->forDepartment($departmentId)
                : null;
            $departmentQuestionIds = $departmentScopeQuery
                ? (clone $departmentScopeQuery)->select('q.id')
                : null;
            // Approved curriculum locations for this department (mappings union
            // legacy primary columns). Shared with the performance service.
            $departmentLocations = ($departmentScopeQuery && Schema::hasTable('question_curriculum_mappings'))
                ? $this->departmentScope->locationsForDepartment($departmentId)
                : null;

            $departmentCourseLocations = $departmentLocations
                ? DB::query()->fromSub(clone $departmentLocations, 'course_locations')
                    ->select('question_id', 'course_id')
                    ->distinct()
                : null;
            $departmentTopicLocations = $departmentLocations
                ? DB::query()->fromSub(clone $departmentLocations, 'topic_locations')
                    ->select('question_id', 'course_id', 'topic_id')
                    ->distinct()
                : null;

            $timeColumn = Schema::hasColumn('student_answers', 'time_taken_seconds')
                ? 'sa.time_taken_seconds'
                : 'NULL';
            $difficultyColumn = Schema::hasColumn('questions', 'difficulty')
                ? 'q.difficulty'
                : 'NULL';

            // Same valid-answer rules and department scope for every metric on
            // the page. The shared helper also filters these in the service.
            $answers = ValidPerformanceAnswers::query($studentId)
                ->when($departmentQuestionIds !== null, fn ($query) => $query->whereIn('sa.question_id', $departmentQuestionIds));

            // A retried question counts once: use the latest graded answer per
            // question (latest attempt, then latest answer time, then row id).
            // Some production database snapshots predate student_answers.answered_at;
            // fall back to attempt timestamps instead of generating an invalid SQL query.
            $answerTimeOrder = Schema::hasColumn('student_answers', 'answered_at')
                ? 'COALESCE(sa.answered_at, ea.completed_at, ea.end_time, ea.created_at)'
                : 'COALESCE(ea.completed_at, ea.end_time, ea.created_at)';
            $latestAnswerIds = DB::query()->fromSub(
                (clone $answers)->selectRaw(
                    'sa.id as id, ROW_NUMBER() OVER (PARTITION BY sa.question_id ORDER BY ' .
                    'COALESCE(ea.completed_at, ea.end_time, ea.created_at) DESC, ' .
                    $answerTimeOrder . ' DESC, sa.id DESC) as answer_rank'
                ),
                'ranked_answers'
            )->where('answer_rank', 1)->select('id');

            $latestAnswers = (clone $answers)->whereIn('sa.id', $latestAnswerIds);

            $summary = (clone $latestAnswers)->selectRaw(
                'COUNT(*) as total_questions_attempted,
                 SUM(CASE WHEN sa.is_correct = 1 THEN 1 ELSE 0 END) as total_correct,
                 SUM(CASE WHEN sa.is_correct = 0 THEN 1 ELSE 0 END) as total_incorrect'
            )->first();

            // Count completed exams independently of answer rows. An exam can
            // be completed with zero saved answers and must still count as an attempt.
            $completedAttempts = DB::table('exam_attempts')
                ->where('user_id', $studentId)
                ->whereNull('deleted_at')
                ->where('status', 'completed');

            $totalAttempts = (clone $completedAttempts)->count();
            $attemptTotals = (clone $completedAttempts)->selectRaw(
                'COALESCE(SUM(total_questions), 0) as total_questions,
                 COALESCE(SUM(correct_answers), 0) as total_correct,
                 COALESCE(SUM(wrong_answers), 0) as total_incorrect,
                 COALESCE(SUM(skipped_answers), 0) as total_skipped'
            )->first();
            $completedQuestionCount = (int) ($attemptTotals->total_questions ?? 0);

            // Older attempts set time_taken to 0 when started and never populated
            // it on submission. Recover their elapsed duration from server timestamps.
            $studySeconds = (int) (clone $completedAttempts)->selectRaw(
                'COALESCE(SUM(
                    CASE
                        WHEN COALESCE(time_taken, 0) > 0 THEN time_taken
                        WHEN start_time IS NOT NULL AND COALESCE(completed_at, end_time) IS NOT NULL
                            THEN GREATEST(TIMESTAMPDIFF(SECOND, start_time, COALESCE(completed_at, end_time)), 0)
                        ELSE 0
                    END
                ), 0) as total_seconds'
            )->value('total_seconds');

            $averageTrackedAnswerTime = Schema::hasColumn('student_answers', 'time_taken_seconds')
                ? (clone $latestAnswers)->where('sa.time_taken_seconds', '>', 0)->avg('sa.time_taken_seconds')
                : null;

            // All overview breakdowns use the same graded answer rows above.
            // Attempt-level totals are retained only for the separate skipped
            // count and legacy duration estimate; they must not inflate accuracy.
            $total = (int) ($summary->total_questions_attempted ?? 0);
            $correct = (int) ($summary->total_correct ?? 0);
            $incorrect = (int) ($summary->total_incorrect ?? 0);
            $skipped = (int) ($attemptTotals->total_skipped ?? 0);
            $accuracy = $total > 0 ? round(($correct / $total) * 100, 1) : 0.0;

            $courseAttribution = $departmentLocations !== null ? 'department_mapping.course_id' : 'q.course_id';
            $courseAnswerRows = (clone $latestAnswers)
                ->when($departmentCourseLocations !== null, fn ($query) => $query->leftJoinSub($departmentCourseLocations, 'department_mapping', function ($join) {
                    $join->on('department_mapping.question_id', '=', 'sa.question_id');
                }))
                ->selectRaw(
                    'sa.id as answer_id, ' . $courseAttribution . ' as course_id, ' .
                    'sa.is_correct, ' . $timeColumn . ' as time_taken_seconds'
                )
                ->distinct();

            // Deduplicate by answer + course. Multiple topic mappings within one
            // course must not inflate that course's answer count.
            $courseRows = DB::query()
                ->fromSub($courseAnswerRows, 'answer_course_rows')
                ->leftJoin('courses as c', 'c.id', '=', 'answer_course_rows.course_id')
                ->selectRaw(
                    "answer_course_rows.course_id, COALESCE(c.name, 'Unmapped course') as course_name, " .
                    'COUNT(*) as total, SUM(CASE WHEN answer_course_rows.is_correct = 1 THEN 1 ELSE 0 END) as correct, ' .
                    'AVG(answer_course_rows.time_taken_seconds) as avg_time_seconds'
                )
                ->groupBy('answer_course_rows.course_id', 'c.id', 'c.name')
                ->orderByDesc('total')
                ->get();

            $byCourse = [];
            foreach ($courseRows as $row) {
                $courseAccuracy = (int) $row->total > 0 ? round(((int) $row->correct / (int) $row->total) * 100, 1) : 0.0;
                // Course names are not unique. Key by stable course ID so
                // two departments' identically named courses cannot overwrite each other.
                $courseKey = $row->course_id !== null ? (string) $row->course_id : 'unmapped';
                $byCourse[$courseKey] = [
                    'course_id' => $row->course_id !== null ? (int) $row->course_id : null,
                    'name' => $row->course_name,
                    'total' => (int) $row->total,
                    'correct' => (int) $row->correct,
                    'accuracy' => $courseAccuracy,
                    'mastery' => $courseAccuracy >= 90 ? 'mastery' : ($courseAccuracy >= 80 ? 'proficient' : ($courseAccuracy >= 60 ? 'developing' : 'emerging')),
                    'avg_time_seconds' => $row->avg_time_seconds !== null ? round((float) $row->avg_time_seconds, 1) : 0,
                ];
            }

            $topicCourseAttribution = $departmentLocations !== null ? 'department_mapping.course_id' : 'q.course_id';
            $topicAttribution = $departmentLocations !== null ? 'department_mapping.topic_id' : 'q.topic_id';
            $topicAnswerRows = (clone $latestAnswers)
                ->when($departmentTopicLocations !== null, fn ($query) => $query->leftJoinSub($departmentTopicLocations, 'department_mapping', function ($join) {
                    $join->on('department_mapping.question_id', '=', 'sa.question_id');
                }))
                ->selectRaw(
                    'sa.id as answer_id, ' . $topicCourseAttribution . ' as course_id, ' .
                    $topicAttribution . ' as topic_id, sa.is_correct'
                )
                ->distinct();

            // One answer can support more than one approved curriculum topic,
            // but duplicate mapping rows for the same topic count only once.
            $topicRows = DB::query()
                ->fromSub($topicAnswerRows, 'answer_topic_rows')
                ->leftJoin('topics as t', 't.id', '=', 'answer_topic_rows.topic_id')
                ->leftJoin('courses as c', 'c.id', '=', 'answer_topic_rows.course_id')
                ->selectRaw(
                    "answer_topic_rows.course_id, answer_topic_rows.topic_id, " .
                    "COALESCE(c.name, 'Unmapped course') as course_name, " .
                    "COALESCE(t.topic_name, 'Unmapped topic') as topic_name, " .
                    'COUNT(*) as total, SUM(CASE WHEN answer_topic_rows.is_correct = 1 THEN 1 ELSE 0 END) as correct'
                )
                ->groupBy('answer_topic_rows.course_id', 'answer_topic_rows.topic_id', 'c.id', 'c.name', 't.id', 't.topic_name')
                ->orderByDesc('total')
                ->get();

            $byTopic = $topicRows->map(function ($row) {
                $topicAccuracy = (int) $row->total > 0 ? round(((int) $row->correct / (int) $row->total) * 100, 1) : 0.0;
                return [
                    'course_id' => $row->course_id !== null ? (int) $row->course_id : null,
                    'topic_id' => $row->topic_id !== null ? (int) $row->topic_id : null,
                    'course' => $row->course_name,
                    'topic' => $row->topic_name,
                    'total' => (int) $row->total,
                    'correct' => (int) $row->correct,
                    'accuracy' => $topicAccuracy,
                    'mastery' => $topicAccuracy >= 90 ? 'mastery' : ($topicAccuracy >= 80 ? 'proficient' : ($topicAccuracy >= 60 ? 'developing' : 'emerging')),
                ];
            })->values()->all();

            // Bloom tagging was added after the original question schema.
            // Treat it as unclassified on older installations where the column
            // has not been migrated, rather than failing the entire overview.
            $bloomColumn = Schema::hasColumn('questions', 'bloom_level')
                ? 'q.bloom_level'
                : 'NULL';
            // Group by the underlying column only. MariaDB strict mode does not
            // reliably accept a COALESCE/NULLIF expression around a grouped column.
            $bloomRows = (clone $latestAnswers)
                ->selectRaw($bloomColumn . " as level, COUNT(*) as total, SUM(CASE WHEN sa.is_correct = 1 THEN 1 ELSE 0 END) as correct")
                ->groupBy(DB::raw($bloomColumn))->get();
            $byBloom = [];
            foreach ($bloomRows as $row) {
                $rawLevel = trim((string) ($row->level ?? ''));
                $key = $rawLevel !== '' ? ucfirst(strtolower($rawLevel)) : 'Unclassified';
                $n = (int) $row->total;
                $c = (int) $row->correct;
                $byBloom[$key] ??= ['total' => 0, 'correct' => 0];
                $byBloom[$key]['total'] += $n;
                $byBloom[$key]['correct'] += $c;
            }
            foreach ($byBloom as &$bloomStat) {
                $bloomStat['accuracy'] = $bloomStat['total'] > 0 ? round(($bloomStat['correct'] / $bloomStat['total']) * 100, 1) : 0;
            }
            unset($bloomStat);

            $difficultyRows = (clone $latestAnswers)
                ->selectRaw($difficultyColumn . " as level, COUNT(*) as total, SUM(CASE WHEN sa.is_correct = 1 THEN 1 ELSE 0 END) as correct")
                ->groupBy(DB::raw($difficultyColumn))->get();
            $byDifficulty = [];
            foreach ($difficultyRows as $row) {
                $rawLevel = trim((string) ($row->level ?? ''));
                $key = $rawLevel !== '' ? ucfirst(strtolower($rawLevel)) : 'Unclassified';
                $n = (int) $row->total;
                $c = (int) $row->correct;
                $byDifficulty[$key] ??= ['total' => 0, 'correct' => 0];
                $byDifficulty[$key]['total'] += $n;
                $byDifficulty[$key]['correct'] += $c;
            }
            foreach ($byDifficulty as &$difficultyStat) {
                $difficultyStat['accuracy'] = $difficultyStat['total'] > 0 ? round(($difficultyStat['correct'] / $difficultyStat['total']) * 100, 1) : 0;
            }
            unset($difficultyStat);

            $activityRows = DB::table('exam_attempts as ea')
                ->leftJoin('exams as e', 'e.id', '=', 'ea.exam_id')
                ->leftJoin('exam_categories as ec', 'ec.id', '=', 'e.category_id')
                ->leftJoin('student_answers as sa', function ($join) use ($departmentQuestionIds) {
                    $join->on('sa.attempt_id', '=', 'ea.id')
                        ->whereNull('sa.deleted_at')
                        ->whereNotNull('sa.is_correct')
                        ->whereExists(function ($validQuestion) {
                            $validQuestion->selectRaw('1')
                                ->from('questions as q')
                                ->whereColumn('q.id', 'sa.question_id')
                                ->where('q.approved', true)
                                ->whereNull('q.deleted_at')
                                ->where(function ($type) {
                                    $type->whereNull('q.question_type')
                                        ->orWhereNotIn('q.question_type', ['image', 'view_only', 'view-only']);
                                })
                                ->where(function ($visualization) {
                                    $visualization->whereNull('q.visualization_type')
                                        ->orWhereNotIn('q.visualization_type', ['view_only', 'view-only']);
                                });
                        })
                        ->where(function ($answered) {
                            $answered->whereNotNull('sa.selected_option_id')
                                ->orWhereNotNull('sa.selected_option')
                                ->orWhereRaw("TRIM(COALESCE(sa.answer_text, '')) <> ''");
                        })
                        ->when($departmentQuestionIds !== null, fn ($scope) => $scope->whereIn('sa.question_id', $departmentQuestionIds));
                })
                ->where('ea.user_id', $studentId)
                ->whereNull('ea.deleted_at')
                ->where('ea.status', 'completed')
                ->selectRaw("ea.id, COALESCE(e.exam_title, 'Practice exam') as exam_title, COALESCE(ec.name, 'Exam') as category, COALESCE(ea.completed_at, ea.end_time, ea.created_at) as activity_date, COUNT(sa.id) as total, SUM(CASE WHEN sa.is_correct = 1 THEN 1 ELSE 0 END) as correct")
                ->groupBy('ea.id', 'e.exam_title', 'ec.name', 'ea.completed_at', 'ea.end_time', 'ea.created_at')
                ->orderByRaw('COALESCE(ea.completed_at, ea.end_time, ea.created_at) DESC')
                ->limit(10)->get();

            $recentActivity = $activityRows->map(fn ($row) => [
                'date' => $row->activity_date,
                'exam_title' => $row->exam_title,
                'category' => $row->category,
                'score' => (int) $row->total > 0 ? round(((int) $row->correct / (int) $row->total) * 100, 1) : 0,
                'correct' => (int) $row->correct,
                'total' => (int) $row->total,
            ])->values()->all();

            $weakCourses = [];
            $strongCourses = [];
            foreach ($byCourse as $name => $stats) {
                $item = ['name' => $name, ...$stats];
                if ($stats['total'] >= 5 && $stats['accuracy'] < 60) $weakCourses[] = $item;
                if ($stats['total'] >= 5 && $stats['accuracy'] >= 80) $strongCourses[] = $item;
            }
            $weakTopics = array_values(array_filter($byTopic, fn ($row) => $row['total'] >= 5 && $row['accuracy'] < 60));
            $strongTopics = array_values(array_filter($byTopic, fn ($row) => $row['total'] >= 5 && $row['accuracy'] >= 80));
            // Prefer actual per-question timings. If legacy answers have no timing,
            // estimate the average from completed exam duration / exam question count.
            $avgTimeSource = $averageTrackedAnswerTime !== null
                ? 'measured'
                : (($completedQuestionCount > 0 && $studySeconds > 0) ? 'estimated' : 'unavailable');
            $avgTime = $averageTrackedAnswerTime !== null
                ? (int) round((float) $averageTrackedAnswerTime)
                : (($completedQuestionCount > 0 && $studySeconds > 0)
                    ? (int) round($studySeconds / $completedQuestionCount)
                    : 0);

            return $this->successResponse([
                'overview' => [
                    'total_attempts' => $totalAttempts,
                    'total_questions_attempted' => $total,
                    'total_correct' => $correct,
                    'total_incorrect' => $incorrect,
                    'total_skipped' => $skipped,
                    'overall_accuracy' => $accuracy,
                    'average_time_per_question' => $avgTime,
                    'average_time_per_question_source' => $avgTimeSource,
                    'total_study_time_seconds' => max(0, $studySeconds),
                    'mastery' => $accuracy >= 90 ? 'mastery' : ($accuracy >= 80 ? 'proficient' : ($accuracy >= 60 ? 'developing' : ($total > 0 ? 'emerging' : 'insufficient'))),
                ],
                'by_course' => $byCourse,
                'by_topic' => $byTopic,
                'by_bloom_level' => $byBloom,
                'by_difficulty' => $byDifficulty,
                'insights' => [
                    'weak_courses' => $weakCourses,
                    'strong_courses' => $strongCourses,
                    'weak_topics' => $weakTopics,
                    'strong_topics' => $strongTopics,
                ],
                'recent_activity' => $recentActivity,
                'recommendations' => [],
            ]);
        } catch (\Throwable $exception) {
            return $this->serverErrorResponse('Failed to calculate performance overview.', $exception);
        }
    }

    public function getMyPerformance(): JsonResponse
    {
        $user = Auth::user();

        if (!$user) {
            return $this->unauthorizedResponse();
        }

        try {
            $data = $this->performanceService->getPerformance($user->id);

            return $this->successResponse($data);
        } catch (\Exception $e) {
            return $this->serverErrorResponse('Failed to fetch performance: ' . $e->getMessage(), $e);
        }
    }

    public function getStudentPerformance(int $studentId): JsonResponse
    {
        $user = Auth::user();

        if (!$user) {
            return $this->unauthorizedResponse();
        }

        if (!$user->hasRole('admin') && !$user->hasRole('teacher')) {
            return $this->forbiddenResponse('Admin or teacher access required');
        }

        // Teachers may view only students explicitly assigned to them.
        if ($user->hasRole('teacher') && !TeacherStudent::query()
            ->where('teacher_id', $user->id)
            ->where('student_id', $studentId)
            ->exists()) {
            return $this->forbiddenResponse('You can only view performance for assigned students');
        }

        try {
            $data = $this->performanceService->getPerformance($studentId);

            return $this->successResponse($data);
        } catch (\Exception $e) {
            return $this->serverErrorResponse('Failed to fetch student performance: ' . $e->getMessage(), $e);
        }
    }

    public function getMyChallengeQuestions(string $mode = 'weak_topics'): JsonResponse
    {
        $user = Auth::user();

        if (!$user) {
            return $this->unauthorizedResponse();
        }

        if (!in_array($mode, ['global', 'weak_topics', 'mixed'])) {
            $mode = 'weak_topics';
        }

        try {
            $challengeQuestions = $this->performanceService->getChallengeQuestions($user->id, $mode);

            return $this->successResponse([
                'mode' => $mode,
                'challenge_questions' => $challengeQuestions,
                'total_questions' => count($challengeQuestions),
            ]);
        } catch (\Exception $e) {
            return $this->serverErrorResponse('Failed to fetch challenge questions: ' . $e->getMessage(), $e);
        }
    }

    public function searchMyTopicPerformance(): JsonResponse
    {
        $user = Auth::user();

        if (!$user) {
            return $this->unauthorizedResponse();
        }

        $searchTerm = request('q', '');

        if (strlen($searchTerm) < 2) {
            return $this->errorResponse('Search term must be at least 2 characters', 400);
        }

        try {
            $results = $this->performanceService->searchTopicPerformance($user->id, $searchTerm);

            return $this->successResponse([
                'search_term' => $searchTerm,
                'results' => $results,
            ]);
        } catch (\Exception $e) {
            return $this->serverErrorResponse('Failed to search topics: ' . $e->getMessage(), $e);
        }
    }

    public function getQuestionTypeAnalysis(): JsonResponse
    {
        $user = Auth::user();

        if (!$user) {
            return $this->unauthorizedResponse();
        }

        try {
            $data = $this->performanceService->getPerformance($user->id);

            return $this->successResponse($data['question_type_analysis']);
        } catch (\Exception $e) {
            return $this->serverErrorResponse('Failed to fetch question type analysis: ' . $e->getMessage(), $e);
        }
    }

    /**
     * GET /api/v1/performance/study-analytics
     */
    public function getStudyAnalytics(): JsonResponse
    {
        $user = Auth::user();

        if (!$user) {
            return $this->unauthorizedResponse();
        }

        $period = request('period', '30d');

        try {
            $service = new \App\Services\StudentStudyAnalyticsService();
            $data = $service->getAnalytics($user->id, $period);

            return $this->successResponse($data);
        } catch (\Exception $e) {
            return $this->serverErrorResponse('Failed to fetch study analytics: ' . $e->getMessage(), $e);
        }
    }

    /**
     * GET /api/v1/student/real-exam/overview
     * Get Real Exam performance overview statistics
     */
    public function getRealExamOverview(): JsonResponse
    {
        $user = Auth::user();

        if (!$user) {
            return $this->unauthorizedResponse();
        }

        try {
            $data = $this->performanceService->getRealExamOverview($user->id);

            return $this->successResponse($data);
        } catch (\Exception $e) {
            return $this->serverErrorResponse('Failed to fetch Real Exam overview: ' . $e->getMessage(), $e);
        }
    }

    /**
     * GET /api/v1/student/real-exam/history
     * Get paginated Real Exam attempt history
     */
    public function getRealExamHistory(): JsonResponse
    {
        $user = Auth::user();

        if (!$user) {
            return $this->unauthorizedResponse();
        }

        try {
            $page = request('page', 1);
            $perPage = request('per_page', 15);
            $status = request('status'); // Filter by status: completed, submitted, expired, active
            $search = request('search'); // Search by exam title

            $data = $this->performanceService->getRealExamHistory($user->id, $page, $perPage, $status, $search);

            return $this->successResponse($data);
        } catch (\Exception $e) {
            return $this->serverErrorResponse('Failed to fetch Real Exam history: ' . $e->getMessage(), $e);
        }
    }

    /**
     * GET /api/v1/student/real-exam/{attemptId}
     * Get detailed Real Exam result for a specific attempt
     */
    public function getRealExamResult(int $attemptId): JsonResponse
    {
        $user = Auth::user();

        if (!$user) {
            return $this->unauthorizedResponse();
        }

        try {
            $data = $this->performanceService->getRealExamResult($user->id, $attemptId);

            if (!$data) {
                return $this->errorResponse('Attempt not found or not authorized', 404);
            }

            return $this->successResponse($data);
        } catch (\Exception $e) {
            return $this->serverErrorResponse('Failed to fetch Real Exam result: ' . $e->getMessage(), $e);
        }
    }
}
