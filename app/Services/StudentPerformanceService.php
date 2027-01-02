<?php

namespace App\Services;

use App\Models\ExamAttempt;
use App\Models\Question;
use App\Models\StudentAnswer;
use App\Services\Performance\LatestAnswerSelector;
use App\Services\Performance\ValidPerformanceAnswers;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Performance data for the student Performance page.
 *
 * Every metric uses the same rules as GET /student/performance/overview:
 * valid graded answers from completed, non-deleted attempts, approved and
 * scoreable questions, department-scoped curriculum attribution, and one
 * latest answer per question (retries do not double count).
 */
class StudentPerformanceService
{
    private ?int $studentId;
    private int $minAttemptsThreshold = 5;
    private int $globalMinAttempts = 20;

    public function __construct(?int $studentId = null)
    {
        $this->studentId = $studentId;
    }

    public function setStudentId(int $studentId): self
    {
        $this->studentId = $studentId;
        return $this;
    }

    public function getPerformance(?int $studentId = null): array
    {
        $studentId = $studentId ?? $this->studentId;

        if (!$studentId) {
            return ['error' => 'Student ID required'];
        }

        $answers = $this->latestValidAnswers($studentId);
        $topicAnalysis = $this->buildTopicAnalysis($studentId, $answers);
        $questionTypeAnalysis = $this->buildQuestionTypeAnalysis($answers);
        $weakTopics = array_values(array_filter($topicAnalysis, fn ($topic) =>
            $topic['classification'] === 'weak' && $topic['total_attempted'] >= $this->minAttemptsThreshold
        ));
        $strongTopics = array_values(array_filter($topicAnalysis, fn ($topic) =>
            $topic['classification'] === 'strong' && $topic['total_attempted'] >= $this->minAttemptsThreshold
        ));

        return [
            'overall_performance' => $this->buildOverallPerformance($answers),
            'topic_analysis' => $topicAnalysis,
            'weak_topics' => $weakTopics,
            'strong_topics' => $strongTopics,
            'question_type_analysis' => $questionTypeAnalysis,
            'recommendations' => $this->buildRecommendations($weakTopics, $strongTopics, $questionTypeAnalysis),
            'challenge_questions' => $this->getChallengeQuestions($studentId),
        ];
    }

    private function departmentIdFor(int $studentId): int
    {
        return (int) (DB::table('users')->where('id', $studentId)->value('department_id') ?? 0);
    }

    /**
     * Latest graded valid answer per question for this student.
     */
    private function latestValidAnswers(int $studentId): Collection
    {
        $query = ValidPerformanceAnswers::query($studentId)
            ->select([
                'sa.id',
                'sa.attempt_id',
                'sa.question_id',
                'sa.is_correct',
                'sa.selected_option_id',
                'sa.selected_option',
                'sa.answer_text',
                'sa.answered_at',
                'ea.completed_at',
                'ea.end_time',
                'ea.created_at as attempt_created_at',
                'q.course_id',
                'q.topic_id',
                'q.question_type',
            ]);

        $departmentId = $this->departmentIdFor($studentId);
        if ($departmentId > 0) {
            $questionIds = app(StudentDepartmentQuestionBankScope::class)
                ->forDepartment($departmentId)
                ->select('q.id')
                ->distinct();
            $query->whereIn('sa.question_id', $questionIds);
        }

        $rows = $query->orderBy('sa.id')->get();

        $attemptOrder = [];
        foreach ($rows as $row) {
            $attemptOrder[$row->attempt_id] = $row->completed_at ?? $row->end_time ?? $row->attempt_created_at;
        }

        $selection = LatestAnswerSelector::select($rows, $attemptOrder);

        return $selection['latest']->values();
    }

    private function buildOverallPerformance(Collection $answers): array
    {
        $total = $answers->count();
        $correct = $answers->filter(fn ($answer) => (bool) $answer->is_correct)->count();
        $wrong = $total - $correct;
        $accuracy = $total > 0 ? round(($correct / $total) * 100, 1) : 0;

        return [
            'total_questions_attempted' => $total,
            'correct_answers' => $correct,
            'wrong_answers' => $wrong,
            'accuracy_percentage' => $accuracy,
        ];
    }

    private function buildTopicAnalysis(int $studentId, Collection $answers): array
    {
        if ($answers->isEmpty()) {
            return [];
        }

        $questionIds = $answers->pluck('question_id')->map(fn ($id) => (int) $id)->unique()->values()->all();
        $departmentId = $this->departmentIdFor($studentId);

        // Question => approved department curriculum locations (course + topic).
        $locations = [];
        if ($departmentId > 0 && Schema::hasTable('question_curriculum_mappings')) {
            $locationRows = DB::query()->fromSub(
                clone app(StudentDepartmentQuestionBankScope::class)->locationsForDepartment($departmentId),
                'locations'
            )
                ->whereIn('question_id', $questionIds)
                ->select('question_id', 'course_id', 'topic_id')
                ->distinct()
                ->get();

            foreach ($locationRows as $row) {
                $locations[(int) $row->question_id][] = [
                    'course_id' => $row->course_id !== null ? (int) $row->course_id : null,
                    'topic_id' => $row->topic_id !== null ? (int) $row->topic_id : null,
                ];
            }
        }

        $groups = [];
        foreach ($answers as $answer) {
            $questionId = (int) $answer->question_id;
            $questionLocations = $locations[$questionId] ?? [[
                'course_id' => $answer->course_id !== null ? (int) $answer->course_id : null,
                'topic_id' => $answer->topic_id !== null ? (int) $answer->topic_id : null,
            ]];

            foreach ($questionLocations as $location) {
                $key = ($location['course_id'] ?? 'none') . ':' . ($location['topic_id'] ?? 'none');
                if (!isset($groups[$key])) {
                    $groups[$key] = [
                        'course_id' => $location['course_id'],
                        'topic_id' => $location['topic_id'],
                        'total' => 0,
                        'correct' => 0,
                    ];
                }
                $groups[$key]['total']++;
                if ((bool) $answer->is_correct) {
                    $groups[$key]['correct']++;
                }
            }
        }

        $topicIds = collect($groups)->pluck('topic_id')->filter()->unique()->values()->all();
        $courseIds = collect($groups)->pluck('course_id')->filter()->unique()->values()->all();

        $topicNames = $topicIds
            ? DB::table('topics')->whereIn('id', $topicIds)->pluck('topic_name', 'id')->all()
            : [];
        $courseNames = $courseIds
            ? DB::table('courses')->whereIn('id', $courseIds)->pluck('name', 'id')->all()
            : [];

        $result = [];
        foreach ($groups as $group) {
            $total = (int) $group['total'];
            $correct = (int) $group['correct'];
            $accuracy = $total > 0 ? round(($correct / $total) * 100, 1) : 0;
            $topicId = $group['topic_id'];
            $courseId = $group['course_id'];

            $result[] = [
                'topic_id' => $topicId,
                'topic_name' => $topicId !== null ? ($topicNames[$topicId] ?? 'Unmapped topic') : 'Unmapped topic',
                'course_id' => $courseId,
                'course_name' => $courseId !== null ? ($courseNames[$courseId] ?? 'Unmapped course') : 'Unmapped course',
                'total_attempted' => $total,
                'correct_answers' => $correct,
                'wrong_answers' => $total - $correct,
                'accuracy_percentage' => $accuracy,
                'classification' => $accuracy >= 80 ? 'strong' : ($accuracy < 60 ? 'weak' : 'average'),
            ];
        }

        usort($result, function ($a, $b) {
            return [$b['total_attempted'], $a['topic_id']] <=> [$a['total_attempted'], $b['topic_id']];
        });

        return $result;
    }

    private function buildQuestionTypeAnalysis(Collection $answers): array
    {
        $types = [];
        foreach ($answers as $answer) {
            $type = $answer->question_type;
            $type = ($type === null || trim((string) $type) === '') ? 'unknown' : (string) $type;
            if (!isset($types[$type])) {
                $types[$type] = ['total' => 0, 'correct' => 0];
            }
            $types[$type]['total']++;
            if ((bool) $answer->is_correct) {
                $types[$type]['correct']++;
            }
        }

        $result = [];
        $strongestType = null;
        $weakestType = null;
        $strongestAccuracy = 0;
        $weakestAccuracy = 100;

        foreach ($types as $type => $data) {
            $total = (int) $data['total'];
            $correct = (int) $data['correct'];
            $accuracy = $total > 0 ? round(($correct / $total) * 100, 1) : 0;

            if ($total >= $this->minAttemptsThreshold) {
                if ($strongestType === null || $accuracy > $strongestAccuracy) {
                    $strongestAccuracy = $accuracy;
                    $strongestType = $type;
                }
                if ($weakestType === null || $accuracy < $weakestAccuracy) {
                    $weakestAccuracy = $accuracy;
                    $weakestType = $type;
                }
            }

            $result[] = [
                'question_type' => $type,
                'total_attempted' => $total,
                'correct_answers' => $correct,
                'wrong_answers' => $total - $correct,
                'accuracy_percentage' => $accuracy,
            ];
        }

        usort($result, function ($a, $b) {
            return $b['total_attempted'] <=> $a['total_attempted'];
        });

        return [
            'types' => $result,
            'strongest_type' => $strongestType,
            'strongest_accuracy' => $strongestType !== null ? $strongestAccuracy : 0,
            'weakest_type' => $weakestType,
            'weakest_accuracy' => $weakestType !== null ? $weakestAccuracy : 0,
        ];
    }

    private function buildRecommendations(array $weakTopics, array $strongTopics, array $typeAnalysis): array
    {
        $recommendations = [];

        foreach ($weakTopics as $topic) {
            $recommendations[] = [
                'type' => 'weak_topic',
                'message' => "Focus more on {$topic['topic_name']} ({$topic['accuracy_percentage']}% accuracy)",
                'topic_id' => $topic['topic_id'],
                'topic_name' => $topic['topic_name'],
                'accuracy' => $topic['accuracy_percentage'],
                'action' => 'Practice more questions in this topic',
            ];
        }

        foreach ($strongTopics as $topic) {
            $recommendations[] = [
                'type' => 'strong_topic',
                'message' => "You are strong in {$topic['topic_name']} ({$topic['accuracy_percentage']}% accuracy)",
                'topic_id' => $topic['topic_id'],
                'topic_name' => $topic['topic_name'],
                'accuracy' => $topic['accuracy_percentage'],
                'action' => 'Great job! Keep practicing to maintain your skills',
            ];
        }

        if ($typeAnalysis['weakest_type']) {
            $recommendations[] = [
                'type' => 'weak_question_type',
                'message' => "You struggle with {$typeAnalysis['weakest_type']} questions ({$typeAnalysis['weakest_accuracy']}% accuracy)",
                'question_type' => $typeAnalysis['weakest_type'],
                'accuracy' => $typeAnalysis['weakest_accuracy'],
                'action' => 'Practice more ' . $typeAnalysis['weakest_type'] . ' questions',
            ];
        }

        if ($typeAnalysis['strongest_type']) {
            $recommendations[] = [
                'type' => 'strong_question_type',
                'message' => "You excel at {$typeAnalysis['strongest_type']} questions ({$typeAnalysis['strongest_accuracy']}% accuracy)",
                'question_type' => $typeAnalysis['strongest_type'],
                'accuracy' => $typeAnalysis['strongest_accuracy'],
                'action' => 'Great performance! Keep it up',
            ];
        }

        return $recommendations;
    }

    public function getChallengeQuestions(?int $studentId = null, string $mode = 'weak_topics'): array
    {
        $studentId = $studentId ?? $this->studentId;

        $globalStats = $this->globalChallengeStats();

        if ($mode === 'global') {
            return $globalStats;
        }

        if ($mode === 'weak_topics' && $studentId) {
            $weakTopicIds = array_column($this->getWeakTopics($studentId), 'topic_id');

            if (empty($weakTopicIds)) {
                return $globalStats;
            }

            return array_values(array_filter($globalStats, function ($q) use ($weakTopicIds) {
                return in_array($q['topic_id'], $weakTopicIds);
            }));
        }

        if ($mode === 'mixed' && $studentId) {
            $weakTopicIds = array_column($this->getWeakTopics($studentId), 'topic_id');

            $hardQuestions = array_filter($globalStats, function ($q) use ($weakTopicIds) {
                return in_array($q['topic_id'], $weakTopicIds);
            });

            $randomQuestions = array_filter($globalStats, function ($q) use ($weakTopicIds) {
                return !in_array($q['topic_id'], $weakTopicIds);
            });

            return array_values(array_merge(array_slice($hardQuestions, 0, 10), array_slice($randomQuestions, 0, 5)));
        }

        return $globalStats;
    }

    /**
     * Question bank statistics: only valid graded answers count, so deleted
     * and unapproved questions cannot be recommended as challenges.
     */
    private function globalChallengeStats(): array
    {
        $rows = ValidPerformanceAnswers::query()
            ->whereNotNull('q.topic_id')
            ->whereNotNull('q.question_type')
            ->selectRaw(
                'q.id as question_id, q.topic_id, q.question_type, ' .
                'COUNT(*) as total_attempts, ' .
                'SUM(CASE WHEN sa.is_correct = 0 THEN 1 ELSE 0 END) as wrong_answers'
            )
            ->groupBy('q.id', 'q.topic_id', 'q.question_type')
            ->havingRaw('COUNT(*) >= ?', [$this->globalMinAttempts])
            ->orderByRaw('SUM(CASE WHEN sa.is_correct = 0 THEN 1 ELSE 0 END) / COUNT(*) DESC')
            ->limit(30)
            ->get();

        if ($rows->isEmpty()) {
            return [];
        }

        $questions = Question::with('topic')
            ->whereIn('id', $rows->pluck('question_id')->unique()->values()->all())
            ->get()
            ->keyBy('id');

        return $rows->map(function ($row) use ($questions) {
            $question = $questions->get((int) $row->question_id);
            if (!$question) {
                return null;
            }
            $total = (int) $row->total_attempts;
            $wrong = (int) $row->wrong_answers;

            return [
                'question_id' => (int) $row->question_id,
                'question_text' => substr((string) $question->question_text, 0, 100),
                'topic' => $question->topic->topic_name ?? 'Unknown',
                'topic_id' => (int) $row->topic_id,
                'question_type' => $row->question_type,
                'total_attempts' => $total,
                'wrong_answers' => $wrong,
                'failure_rate' => $total > 0 ? round(($wrong / $total) * 100, 1) : 0,
            ];
        })->filter()->values()->all();
    }

    private function getWeakTopics(int $studentId): array
    {
        return array_values(array_filter($this->buildTopicAnalysis($studentId, $this->latestValidAnswers($studentId)), function ($topic) {
            return $topic['classification'] === 'weak' && $topic['total_attempted'] >= $this->minAttemptsThreshold;
        }));
    }

    public function searchTopicPerformance(int $studentId, string $searchTerm): array
    {
        $topicAnalysis = $this->buildTopicAnalysis($studentId, $this->latestValidAnswers($studentId));

        $matchingTopics = array_filter($topicAnalysis, function ($topic) use ($searchTerm) {
            return stripos($topic['topic_name'], $searchTerm) !== false;
        });

        $result = [];
        foreach ($matchingTopics as $topic) {
            $recommendation = $topic['classification'];

            $result[] = [
                'topic_id' => $topic['topic_id'],
                'topic_name' => $topic['topic_name'],
                'total_attempted' => $topic['total_attempted'],
                'accuracy_percentage' => $topic['accuracy_percentage'],
                'recommendation' => $recommendation,
                'feedback' => $recommendation === 'weak'
                    ? 'Practice more to improve your understanding'
                    : 'You are doing well!',
            ];
        }

        return $result;
    }

    /**
     * Get Real Exam performance overview statistics
     */
    public function getRealExamOverview(int $studentId): array
    {
        // Query only Real Exam attempts (source = 'real_exam')
        $query = ExamAttempt::where('user_id', $studentId)
            ->where('source', 'real_exam');

        $totalAttempts = $query->count();

        if ($totalAttempts === 0) {
            return [
                'total_attempts' => 0,
                'completed_attempts' => 0,
                'passed_exams' => 0,
                'failed_exams' => 0,
                'average_score' => 0,
                'total_correct' => 0,
                'total_incorrect' => 0,
                'total_unanswered' => 0,
            ];
        }

        $completedAttempts = (clone $query)
            ->whereIn('attempt_status', ['submitted', 'completed', 'graded'])
            ->count();

        $passedExams = (clone $query)
            ->whereIn('attempt_status', ['submitted', 'completed', 'graded'])
            ->where('passed', true)
            ->count();

        $failedExams = (clone $query)
            ->whereIn('attempt_status', ['submitted', 'completed', 'graded'])
            ->where('passed', false)
            ->count();

        // Calculate average score from completed attempts
        $avgScore = (clone $query)
            ->whereIn('attempt_status', ['submitted', 'completed', 'graded'])
            ->whereNotNull('score')
            ->avg('score');

        // Get answer statistics
        $answerStats = StudentAnswer::whereHas('attempt', function ($q) use ($studentId) {
            $q->where('user_id', $studentId)->where('source', 'real_exam');
        })
        ->select(
            DB::raw('SUM(CASE WHEN is_correct = 1 THEN 1 ELSE 0 END) as total_correct'),
            DB::raw('SUM(CASE WHEN is_correct = 0 THEN 1 ELSE 0 END) as total_incorrect'),
            DB::raw('SUM(CASE WHEN is_correct IS NULL THEN 1 ELSE 0 END) as total_unanswered')
        )
        ->first();

        return [
            'total_attempts' => $totalAttempts,
            'completed_attempts' => $completedAttempts,
            'passed_exams' => $passedExams,
            'failed_exams' => $failedExams,
            'average_score' => round($avgScore ?? 0, 2),
            'total_correct' => (int) ($answerStats->total_correct ?? 0),
            'total_incorrect' => (int) ($answerStats->total_incorrect ?? 0),
            'total_unanswered' => (int) ($answerStats->total_unanswered ?? 0),
        ];
    }

    /**
     * Get paginated Real Exam attempt history
     */
    public function getRealExamHistory(int $studentId, int $page = 1, int $perPage = 15, ?string $status = null, ?string $search = null): array
    {
        $query = ExamAttempt::where('user_id', $studentId)
            ->where('source', 'real_exam')
            ->with(['exam.category', 'exam.department'])
            ->orderBy('created_at', 'desc');

        // Filter by status
        if ($status) {
            $query->where('attempt_status', $status);
        }

        // Search by exam title
        if ($search) {
            $query->whereHas('exam', function ($q) use ($search) {
                $q->where('exam_title', 'like', "%{$search}%");
            });
        }

        $total = $query->count();
        $attempts = $query->offset(($page - 1) * $perPage)
            ->limit($perPage)
            ->get();

        $results = $attempts->map(function ($attempt) {
            // Calculate duration
            $duration = null;
            if ($attempt->start_time && $attempt->end_time) {
                $duration = $attempt->start_time->diffInSeconds($attempt->end_time);
            } elseif ($attempt->start_time && $attempt->completed_at) {
                $duration = $attempt->start_time->diffInSeconds($attempt->completed_at);
            }

            // Get answer counts for this attempt
            $answerCounts = StudentAnswer::where('attempt_id', $attempt->id)
                ->select(
                    DB::raw('SUM(CASE WHEN is_correct = 1 THEN 1 ELSE 0 END) as correct'),
                    DB::raw('SUM(CASE WHEN is_correct = 0 THEN 1 ELSE 0 END) as incorrect'),
                    DB::raw('SUM(CASE WHEN is_correct IS NULL THEN 1 ELSE 0 END) as unanswered'),
                    DB::raw('COUNT(*) as answered')
                )
                ->first();

            $totalQuestions = $attempt->total_questions ?? 0;
            $answered = (int) ($answerCounts->answered ?? 0);
            $correct = (int) ($answerCounts->correct ?? 0);
            $incorrect = (int) ($answerCounts->incorrect ?? 0);
            $unanswered = (int) ($answerCounts->unanswered ?? 0);

            // Calculate percentage
            $score = $attempt->score ? (float) $attempt->score : 0;
            $maxMarks = $attempt->exam->total_points ?? 100;
            $percentage = $maxMarks > 0 ? round(($score / $maxMarks) * 100, 2) : 0;

            // Determine pass/fail result
            $passMark = $attempt->getEffectivePassMark();
            $passed = $attempt->getEffectivePassed();

            // Format status for display
            $statusDisplay = match($attempt->attempt_status) {
                'active' => 'In Progress',
                'submitted', 'completed', 'graded' => 'Submitted',
                'locked' => 'Locked',
                default => ucfirst($attempt->attempt_status),
            };

            // Add time_expired indicator
            if ($attempt->time_expired && $attempt->attempt_status === 'submitted') {
                $statusDisplay = 'Expired';
            }

            return [
                'attempt_id' => $attempt->id,
                'exam_name' => $attempt->exam->exam_title ?? 'Unknown Exam',
                'exam_category' => $attempt->exam->category->category_name ?? 'Real Exam',
                'department' => $attempt->exam->department->name ?? null,
                'university' => $attempt->exam->department->college->name ?? null,
                'attempt_date' => $attempt->start_time?->toIso8601String() ?? $attempt->created_at->toIso8601String(),
                'duration' => $duration, // in seconds
                'total_questions' => $totalQuestions,
                'answered' => $answered,
                'correct' => $correct,
                'incorrect' => $incorrect,
                'unanswered' => $unanswered,
                'score' => $score,
                'maximum_marks' => $maxMarks,
                'percentage' => $percentage,
                'pass_mark' => $passMark,
                'result' => $passed ? 'Passed' : 'Failed',
                'status' => $statusDisplay,
                'attempt_status' => $attempt->attempt_status,
            ];
        })->toArray();

        return [
            'data' => $results,
            'current_page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'last_page' => (int) ceil($total / $perPage),
        ];
    }

    /**
     * Get detailed Real Exam result for a specific attempt
     */
    public function getRealExamResult(int $studentId, int $attemptId): ?array
    {
        $attempt = ExamAttempt::where('id', $attemptId)
            ->where('user_id', $studentId)
            ->where('source', 'real_exam')
            ->with(['exam.category', 'exam.department', 'exam.department.college'])
            ->first();

        if (!$attempt) {
            return null;
        }

        // Don't expose answers for active attempts
        if ($attempt->attempt_status === 'active') {
            return [
                'attempt_id' => $attempt->id,
                'exam_title' => $attempt->exam->exam_title,
                'status' => 'In Progress',
                'attempt_status' => $attempt->attempt_status,
                'started_at' => $attempt->start_time?->toIso8601String(),
                'expires_at' => $attempt->expires_at?->toIso8601String(),
                'message' => 'This attempt is still in progress. Results will be available after submission.',
            ];
        }

        // Calculate duration
        $duration = null;
        if ($attempt->start_time && $attempt->end_time) {
            $duration = $attempt->start_time->diffInSeconds($attempt->end_time);
        } elseif ($attempt->start_time && $attempt->completed_at) {
            $duration = $attempt->start_time->diffInSeconds($attempt->completed_at);
        }

        // Get answer statistics
        $answerCounts = StudentAnswer::where('attempt_id', $attempt->id)
            ->select(
                DB::raw('SUM(CASE WHEN is_correct = 1 THEN 1 ELSE 0 END) as correct'),
                DB::raw('SUM(CASE WHEN is_correct = 0 THEN 1 ELSE 0 END) as incorrect'),
                DB::raw('SUM(CASE WHEN is_correct IS NULL THEN 1 ELSE 0 END) as unanswered'),
                DB::raw('COUNT(*) as answered')
            )
            ->first();

        $totalQuestions = $attempt->total_questions ?? 0;
        $answered = (int) ($answerCounts->answered ?? 0);
        $correct = (int) ($answerCounts->correct ?? 0);
        $incorrect = (int) ($answerCounts->incorrect ?? 0);
        $unanswered = (int) ($answerCounts->unanswered ?? 0);

        // Calculate score and percentage
        $score = $attempt->score ? (float) $attempt->score : 0;
        $maxMarks = $attempt->exam->total_points ?? 100;
        $percentage = $maxMarks > 0 ? round(($score / $maxMarks) * 100, 2) : 0;

        // Pass/fail
        $passMark = $attempt->getEffectivePassMark();
        $passed = $attempt->getEffectivePassed();

        // Get question-level details with answers
        $questionOrder = $attempt->question_order ?? [];
        $questionIds = !empty($questionOrder) ? $questionOrder : [];

        if (empty($questionIds)) {
            // Fallback: get all questions for this exam
            $questionIds = DB::table('exam_questions')
                ->where('exam_id', $attempt->exam_id)
                ->orderBy('order_number')
                ->pluck('question_id')
                ->toArray();
        }

        $questions = DB::table('questions')
            ->whereIn('id', $questionIds)
            ->get()
            ->keyBy('id');

        $questionDetails = [];
        foreach ($questionIds as $index => $questionId) {
            $question = $questions->get($questionId);
            if (!$question) continue;

            $studentAnswer = StudentAnswer::where('attempt_id', $attempt->id)
                ->where('question_id', $questionId)
                ->first();

            $selectedOptionId = $studentAnswer?->selected_option_id;
            $isCorrect = $studentAnswer?->is_correct;
            $pointsAwarded = $studentAnswer?->points ?? 0;

            // Get exam question points
            $examQuestion = DB::table('exam_questions')
                ->where('exam_id', $attempt->exam_id)
                ->where('question_id', $questionId)
                ->first();
            $maxPoints = $examQuestion?->points ?? 1;

            // Get options (don't expose is_correct for active exams, but this is already checked above)
            $options = DB::table('question_options')
                ->where('question_id', $questionId)
                ->orderBy('id')
                ->get()
                ->map(function ($opt) use ($selectedOptionId) {
                    return [
                        'id' => $opt->id,
                        'option_text' => $opt->option_text,
                        'is_selected' => $opt->id == $selectedOptionId,
                        'is_correct' => $opt->is_correct, // Exposed only for completed attempts
                    ];
                })->toArray();

            // Determine answer status
            $answerStatus = 'unanswered';
            if ($studentAnswer) {
                if ($isCorrect === true) {
                    $answerStatus = 'correct';
                } elseif ($isCorrect === false) {
                    $answerStatus = 'incorrect';
                }
            }

            $questionDetails[] = [
                'question_number' => $index + 1,
                'question_id' => $questionId,
                'question_text' => $question->question_text,
                'question_type' => $question->question_type,
                'options' => $options,
                'selected_answer' => $selectedOptionId,
                'correct_answer' => DB::table('question_options')
                    ->where('question_id', $questionId)
                    ->where('is_correct', true)
                    ->value('id'),
                'answer_status' => $answerStatus,
                'points_awarded' => $pointsAwarded,
                'max_points' => $maxPoints,
                'explanation' => $question->explanation,
                'topic' => $question->topic_id ? DB::table('topics')->where('id', $question->topic_id)->value('topic_name') : null,
            ];
        }

        return [
            // Exam information
            'exam_title' => $attempt->exam->exam_title,
            'exam_category' => $attempt->exam->category->category_name ?? 'Real Exam',
            'department' => $attempt->exam->department->name ?? null,
            'university' => $attempt->exam->department->college->name ?? null,
            'exam_date' => $attempt->start_time?->toIso8601String(),
            'start_time' => $attempt->start_time?->toIso8601String(),
            'end_time' => $attempt->end_time?->toIso8601String() ?? $attempt->completed_at?->toIso8601String(),
            'duration' => $duration,
            'allowed_duration' => $attempt->exam->total_time ?? null,
            'status' => $attempt->attempt_status,
            'pass_mark' => $passMark,
            'score' => $score,
            'maximum_marks' => $maxMarks,
            'percentage' => $percentage,
            'passed' => $passed,
            'time_expired' => $attempt->time_expired,

            // Performance summary
            'total_questions' => $totalQuestions,
            'answered' => $answered,
            'correct' => $correct,
            'incorrect' => $incorrect,
            'unanswered' => $unanswered,
            'marks_obtained' => $score,
            'marks_lost' => $maxMarks - $score,

            // Question-by-question review
            'questions' => $questionDetails,
        ];
    }
}
