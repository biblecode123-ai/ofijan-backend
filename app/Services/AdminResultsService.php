<?php

namespace App\Services;

use App\Models\Department;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\ExamCategory;
use App\Models\Question;
use App\Models\StudentAnswer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

/**
 * Read model behind the administrator results dashboard.
 *
 * Every number this service returns is derived from the persisted attempt
 * records using the same rules the backend already applies when it grades an
 * exam (see ExamSubmissionService::updateAttemptScore):
 *
 *   percentage  = round((awarded points / maximum points) * 100, 2)
 *   pass mark   = attempt.pass_mark ?? exam.passing_percentage ?? 50
 *   passed      = percentage >= pass mark
 *
 * The client never receives the raw components to recompute: it receives the
 * persisted score, the marks obtained, the maximum marks, the pass mark and
 * the official outcome.
 */
class AdminResultsService
{
    /** The exam is fully machine graded — no human evaluation is outstanding. */
    public const GRADING_AUTOMATIC = 'automatic';

    /** At least one answered question still waits for a human evaluation. */
    public const GRADING_PENDING = 'pending_review';

    /** Every answered manual question carries a grading record. */
    public const GRADING_REVIEWED = 'reviewed';

    public const OUTCOME_PASSED = 'passed';
    public const OUTCOME_FAILED = 'failed';
    public const OUTCOME_PENDING = 'pending';

    /** Attempt status values the administrator may filter by. */
    public const STATUSES = [
        'completed',
        'in_progress',
        'submitted',
        'graded',
        'expired',
        'abandoned',
        'locked',
    ];

    /** Academic outcomes the administrator may filter by. */
    public const OUTCOMES = [
        self::OUTCOME_PASSED,
        self::OUTCOME_FAILED,
        self::OUTCOME_PENDING,
    ];

    /** Columns the administrator may sort the result list by. */
    public const SORTS = [
        'started_at',
        'completed_at',
        'score',
        'student',
        'exam',
    ];

    /**
     * Question types the backend cannot score automatically.
     * Mirrors StudentAnswer::evaluate() — these fall back to manual grading.
     */
    public const MANUAL_QUESTION_TYPES = ['essay', 'matching', 'text'];

    /* ---------------------------------------------------------------------
     | Filters
     | -------------------------------------------------------------------- */

    /**
     * Normalise the raw request filters into the canonical filter set.
     * Unknown or empty values are dropped so the list, the summary and the
     * export always operate on exactly the same predicate.
     */
    public function normaliseFilters(array $input): array
    {
        $clean = static function ($value): ?string {
            if ($value === null) {
                return null;
            }
            $value = trim((string) $value);
            return $value === '' ? null : $value;
        };

        $int = static function ($value): ?int {
            if ($value === null || $value === '') {
                return null;
            }
            return is_numeric($value) ? (int) $value : null;
        };

        $filters = [
            'search' => $clean($input['search'] ?? null),
            'student_id' => $int($input['student_id'] ?? null),
            'exam_id' => $int($input['exam_id'] ?? null),
            'department_id' => $int($input['department_id'] ?? null),
            'category_id' => $int($input['category_id'] ?? null),
            'status' => $clean($input['status'] ?? null),
            'outcome' => $clean($input['outcome'] ?? null),
            'from_date' => $clean($input['from_date'] ?? null),
            'to_date' => $clean($input['to_date'] ?? null),
            'sort' => $clean($input['sort'] ?? null),
            'direction' => $clean($input['direction'] ?? null),
            'min_score' => ($input['min_score'] ?? null) === null || ($input['min_score'] ?? '') === ''
                ? null
                : (float) $input['min_score'],
            'max_score' => ($input['max_score'] ?? null) === null || ($input['max_score'] ?? '') === ''
                ? null
                : (float) $input['max_score'],
        ];

        if ($filters['status'] !== null && ! in_array($filters['status'], self::STATUSES, true)) {
            $filters['status'] = null;
        }

        if ($filters['outcome'] !== null && ! in_array($filters['outcome'], self::OUTCOMES, true)) {
            $filters['outcome'] = null;
        }

        if ($filters['sort'] !== null && ! in_array($filters['sort'], self::SORTS, true)) {
            $filters['sort'] = null;
        }

        if ($filters['direction'] !== null) {
            $direction = strtolower($filters['direction']);
            $filters['direction'] = in_array($direction, ['asc', 'desc'], true) ? $direction : null;
        }

        return array_filter($filters, static fn ($value) => $value !== null);
    }

    /**
     * Apply the canonical filter set to an attempt query.
     */
    public function applyFilters(Builder $query, array $filters): Builder
    {
        $search = $filters['search'] ?? null;
        if ($search !== null) {
            // Wildcards are stripped so a search term can never widen the query.
            $term = str_replace(['%', '_'], '', $search);
            if ($term !== '') {
                $like = '%' . $term . '%';
                $numeric = ctype_digit($term) ? (int) $term : 0;

                $query->where(function (Builder $q) use ($like, $numeric) {
                    $q->whereHas('user', function (Builder $user) use ($like, $numeric) {
                        $user->where('name', 'like', $like)
                            ->orWhere('email', 'like', $like)
                            ->orWhere('id', $numeric);
                    })->orWhereHas('exam', function (Builder $exam) use ($like) {
                        $exam->where('exam_title', 'like', $like);
                    })->orWhere('id', $numeric);
                });
            }
        }

        if (! empty($filters['student_id'])) {
            $query->where('user_id', $filters['student_id']);
        }

        if (! empty($filters['exam_id'])) {
            $query->where('exam_id', $filters['exam_id']);
        }

        if (! empty($filters['department_id'])) {
            $query->whereHas('exam', function (Builder $exam) use ($filters) {
                $exam->where('department_id', $filters['department_id']);
            });
        }

        if (! empty($filters['category_id'])) {
            $query->whereHas('exam', function (Builder $exam) use ($filters) {
                $exam->where('category_id', $filters['category_id']);
            });
        }

        if (! empty($filters['status'])) {
            $this->applyStatusFilter($query, $filters['status']);
        }

        if (! empty($filters['outcome'])) {
            $this->applyOutcomeFilter($query, $filters['outcome']);
        }

        if (! empty($filters['from_date'])) {
            $query->where('start_time', '>=', $filters['from_date']);
        }

        if (! empty($filters['to_date'])) {
            $query->where('start_time', '<=', $filters['to_date'] . ' 23:59:59');
        }

        if (isset($filters['min_score'])) {
            $query->where('score', '>=', $filters['min_score']);
        }

        if (isset($filters['max_score'])) {
            $query->where('score', '<=', $filters['max_score']);
        }

        return $query;
    }

    private function applyStatusFilter(Builder $query, string $status): void
    {
        switch ($status) {
            case 'in_progress':
                $query->whereIn('status', ['started', 'in_progress']);
                break;
            case 'completed':
                // Matches the "completed" slice of the summary: every attempt
                // the server has finalised, whatever the grading state is.
                $query->where('status', 'completed');
                break;
            case 'submitted':
                $query->where('attempt_status', 'submitted');
                break;
            case 'graded':
                $query->where('attempt_status', 'graded');
                break;
            case 'expired':
                $query->where(function (Builder $q) {
                    $q->where('status', 'expired')->orWhere('time_expired', true);
                });
                break;
            case 'abandoned':
                $query->where('status', 'abandoned');
                break;
            case 'locked':
                $query->where('attempt_status', 'locked');
                break;
        }
    }

    private function applyOutcomeFilter(Builder $query, string $outcome): void
    {
        $pending = $this->pendingEvaluationSql();

        if ($outcome === self::OUTCOME_PENDING) {
            $query->whereRaw($pending);
            return;
        }

        $expression = $outcome === self::OUTCOME_PASSED
            ? $this->passedSql()
            : $this->failedSql();

        $query->whereRaw("exam_attempts.status = 'completed'")
            ->whereRaw("NOT ({$pending})")
            ->whereRaw($expression);
    }

    /* ---------------------------------------------------------------------
     | SQL fragments
     | -------------------------------------------------------------------- */

    /**
     * A completed attempt that still carries an answered manual-grading
     * question without a grading record.
     */
    private function pendingEvaluationSql(): string
    {
        $types = implode("','", self::MANUAL_QUESTION_TYPES);

        return "(exam_attempts.status = 'completed' AND EXISTS (
            SELECT 1 FROM student_answers sa
            INNER JOIN questions q ON q.id = sa.question_id
            WHERE sa.attempt_id = exam_attempts.id
              AND q.question_type IN ('{$types}')
              AND sa.graded_at IS NULL
        ))";
    }

    private function passMarkSql(): string
    {
        return 'COALESCE(exam_attempts.pass_mark, (SELECT e.passing_percentage FROM exams e WHERE e.id = exam_attempts.exam_id), 50)';
    }

    private function passedSql(): string
    {
        return "(exam_attempts.passed = 1 OR (exam_attempts.passed IS NULL AND exam_attempts.score IS NOT NULL AND exam_attempts.score >= {$this->passMarkSql()}))";
    }

    private function failedSql(): string
    {
        return "(exam_attempts.passed = 0 OR (exam_attempts.passed IS NULL AND exam_attempts.score IS NOT NULL AND exam_attempts.score < {$this->passMarkSql()}))";
    }

    /* ---------------------------------------------------------------------
     | Rows
     | -------------------------------------------------------------------- */

    /**
     * Apply the requested ordering to an attempt query.
     *
     * The sort always runs in the database so the server stays the only
     * authority on the order of the page. Student and exam are ordered through
     * a correlated subquery, which keeps the row set free of duplicate
     * columns without joining the related tables.
     */
    public function applySort(Builder $query, array $filters): Builder
    {
        $sort = $filters['sort'] ?? 'started_at';
        $direction = ($filters['direction'] ?? 'desc') === 'asc' ? 'asc' : 'desc';

        switch ($sort) {
            case 'completed_at':
                $query->orderBy('exam_attempts.completed_at', $direction);
                break;
            case 'score':
                $query->orderBy('exam_attempts.score', $direction);
                break;
            case 'student':
                $query->orderByRaw(
                    '(SELECT name FROM users WHERE users.id = exam_attempts.user_id) ' . $direction
                );
                break;
            case 'exam':
                $query->orderByRaw(
                    '(SELECT exam_title FROM exams WHERE exams.id = exam_attempts.exam_id) ' . $direction
                );
                break;
            default:
                $query->orderBy('exam_attempts.start_time', $direction);
                break;
        }

        // A stable secondary key keeps the pagination deterministic.
        return $query->orderBy('exam_attempts.id', 'desc');
    }

    /**
     * Build the attempt query used by the summary.
     *
     * The query is intentionally left unordered: the aggregate counts of the
     * summary must never carry an ORDER BY.
     */
    public function attemptQuery(array $filters = []): Builder
    {
        $query = ExamAttempt::query()
            ->with([
                'user:id,name,email,department_id,phone_number',
                'user.department:id,name,abbreviation',
                'exam:id,exam_title,category_id,department_id,total_time,passing_percentage,active_from,active_until,lifecycle_status,created_by',
                'exam.category:id,name,slug',
                'exam.department:id,name,abbreviation',
                'examMode:id,name',
            ]);

        return $this->applyFilters($query, $filters);
    }

    /**
     * The ordered attempt query used by the result list and the export.
     */
    public function sortedAttemptQuery(array $filters = []): Builder
    {
        return $this->applySort($this->attemptQuery($filters), $filters);
    }

    /**
     * Map a collection of attempts to the administrator result rows.
     *
     * The marks are resolved with two batched queries instead of two queries
     * per row so a page of results stays cheap.
     */
    public function rows($attempts): array
    {
        $attempts = collect($attempts)->values();
        if ($attempts->isEmpty()) {
            return [];
        }

        $attemptIds = $attempts->map(fn (ExamAttempt $a) => $a->id)->all();
        $examIds = $attempts->map(fn (ExamAttempt $a) => $a->exam_id)->filter()->unique()->values()->all();

        $awarded = StudentAnswer::query()
            ->whereIn('attempt_id', $attemptIds)
            ->groupBy('attempt_id')
            ->selectRaw('attempt_id, SUM(COALESCE(points, 0)) as total_points')
            ->pluck('total_points', 'attempt_id');

        $examPoints = $this->examPointMap($examIds);
        $pending = $this->pendingAttemptMap($attemptIds);

        return $attempts->map(function (ExamAttempt $attempt) use ($awarded, $examPoints, $pending) {
            return $this->row($attempt, $awarded, $examPoints, $pending);
        })->all();
    }

    /**
     * Maximum marks per exam, derived from the exam_questions pivot.
     *
     * @return array<int, array<int, int>> question id => points
     */
    private function examPointMap(array $examIds): array
    {
        if ($examIds === []) {
            return [];
        }

        $rows = DB::table('exam_questions')
            ->whereIn('exam_id', $examIds)
            ->get(['exam_id', 'question_id', 'points']);

        $map = [];
        foreach ($rows as $row) {
            $map[(int) $row->exam_id][(int) $row->question_id] = (int) ($row->points ?? 1);
        }

        return $map;
    }

    /**
     * Attempt ids that still wait for a manual evaluation.
     *
     * @return array<int, true>
     */
    private function pendingAttemptMap(array $attemptIds): array
    {
        if ($attemptIds === []) {
            return [];
        }

        $rows = DB::table('student_answers as sa')
            ->join('questions as q', 'q.id', '=', 'sa.question_id')
            ->whereIn('sa.attempt_id', $attemptIds)
            ->whereIn('q.question_type', self::MANUAL_QUESTION_TYPES)
            ->whereNull('sa.graded_at')
            ->distinct()
            ->pluck('sa.attempt_id');

        $map = [];
        foreach ($rows as $attemptId) {
            $map[(int) $attemptId] = true;
        }

        return $map;
    }

    /**
     * Map a single attempt to an administrator result row.
     */
    public function row(ExamAttempt $attempt, $awarded, $examPoints, $pending): array
    {
        $awardedPoints = (int) ($awarded[$attempt->id] ?? 0);
        $questionPoints = $examPoints[$attempt->exam_id] ?? [];

        $maxMarks = array_sum($questionPoints);

        // A capped attempt (access_question_ids) never covers the whole exam.
        $allowed = $attempt->access_question_ids;
        if (is_array($allowed) && $allowed !== []) {
            $allowed = array_flip(array_map('intval', $allowed));
            $maxMarks = 0;
            foreach ($questionPoints as $questionId => $points) {
                if (isset($allowed[$questionId])) {
                    $maxMarks += $points;
                }
            }
        }

        $isPendingEvaluation = $attempt->status === 'completed'
            && isset($pending[$attempt->id]);

        $outcome = $this->outcomeFor($attempt, $isPendingEvaluation);
        $passMark = (int) $attempt->getEffectivePassMark();
        $score = $attempt->score === null ? null : (float) $attempt->score;

        $student = $attempt->user;
        $exam = $attempt->exam;

        return [
            'id' => (int) $attempt->id,
            'attempt_number' => (int) ($attempt->attempt_number ?? 1),
            'student' => [
                'id' => $student?->id !== null ? (int) $student->id : (int) $attempt->user_id,
                'name' => $student?->name,
                'email' => $student?->email,
                'phone_number' => $student?->phone_number,
                'department_id' => $student?->department_id !== null ? (int) $student->department_id : null,
                'department_name' => $student?->department?->name,
            ],
            'exam' => [
                'id' => (int) $attempt->exam_id,
                'title' => $exam?->exam_title,
                'category_id' => $exam?->category_id !== null ? (int) $exam->category_id : null,
                'category_name' => $exam?->category?->name,
                'department_id' => $exam?->department_id !== null ? (int) $exam->department_id : null,
                'department_name' => $exam?->department?->name,
                'duration_minutes' => $exam?->total_time !== null ? (int) $exam->total_time : null,
                'passing_percentage' => $exam?->passing_percentage !== null ? (int) $exam->passing_percentage : null,
                'lifecycle_status' => $exam?->lifecycle_status,
                'active_from' => $exam?->active_from?->toDateTimeString(),
                'active_until' => $exam?->active_until?->toDateTimeString(),
            ],
            'mode' => $attempt->examMode?->name,
            // The canonical attempt status is the backend's own `status` column.
            'status' => $attempt->status,
            // The Real Exam lifecycle state (active / submitted / graded / locked).
            'attempt_state' => $attempt->attempt_status,
            'auto_submitted' => $attempt->auto_submitted_at !== null,
            'time_expired' => (bool) $attempt->time_expired,
            'marks_obtained' => $awardedPoints,
            'max_marks' => $maxMarks > 0 ? $maxMarks : null,
            // The persisted score IS the backend-calculated percentage.
            'score' => $score,
            'percentage' => $score,
            'pass_mark' => $passMark,
            'passed' => $attempt->status === 'completed' ? $attempt->getEffectivePassed() : null,
            'outcome' => $outcome,
            'grading_status' => $this->gradingStatusFor($attempt, $isPendingEvaluation),
            'total_questions' => $attempt->total_questions !== null ? (int) $attempt->total_questions : null,
            'correct_answers' => $attempt->correct_answers !== null ? (int) $attempt->correct_answers : null,
            'wrong_answers' => $attempt->wrong_answers !== null ? (int) $attempt->wrong_answers : null,
            'skipped_answers' => $attempt->skipped_answers !== null ? (int) $attempt->skipped_answers : null,
            'violation_count' => (int) ($attempt->violation_count ?? 0),
            'start_time' => $attempt->start_time?->toDateTimeString(),
            'end_time' => $attempt->end_time?->toDateTimeString(),
            'completed_at' => $attempt->completed_at?->toDateTimeString(),
            'auto_submitted_at' => $attempt->auto_submitted_at?->toDateTimeString(),
            'time_taken_seconds' => $attempt->time_taken !== null ? (int) $attempt->time_taken : null,
        ];
    }

    /**
     * The official academic outcome of a finished attempt.
     *
     * An attempt that still waits for a manual evaluation is reported as
     * pending — it is never silently recorded as a failure.
     */
    public function outcomeFor(ExamAttempt $attempt, bool $isPendingEvaluation): ?string
    {
        if ($attempt->status !== 'completed') {
            return null;
        }

        if ($isPendingEvaluation) {
            return self::OUTCOME_PENDING;
        }

        if ($attempt->passed !== null) {
            return $attempt->passed ? self::OUTCOME_PASSED : self::OUTCOME_FAILED;
        }

        if ($attempt->score === null) {
            return null;
        }

        return (float) $attempt->score >= $attempt->getEffectivePassMark()
            ? self::OUTCOME_PASSED
            : self::OUTCOME_FAILED;
    }

    /**
     * Grading progress of an attempt.
     */
    public function gradingStatusFor(ExamAttempt $attempt, bool $isPendingEvaluation): string
    {
        if ($attempt->status !== 'completed') {
            return self::GRADING_AUTOMATIC;
        }

        return $isPendingEvaluation ? self::GRADING_PENDING : self::GRADING_REVIEWED;
    }

    /* ---------------------------------------------------------------------
     | Summary
     | -------------------------------------------------------------------- */

    /**
     * Summary statistics for the filtered attempt set.
     *
     * Every count is produced by the same SQL predicates the table uses, so
     * the cards and the rows can never disagree. The pass rate only counts
     * attempts with a final outcome — in-progress and pending-evaluation
     * attempts are excluded from both sides of the ratio.
     */
    public function summary(array $filters): array
    {
        $base = $this->attemptQuery($filters);

        $totalAttempts = (clone $base)->count();
        $uniqueStudents = (clone $base)->distinct()->count('user_id');

        $completedAttempts = (clone $base)->where('status', 'completed')->count();
        $inProgressAttempts = (clone $base)->whereIn('status', ['started', 'in_progress'])->count();
        $submittedAttempts = (clone $base)->where('attempt_status', 'submitted')->count();
        $autoSubmittedAttempts = (clone $base)->whereNotNull('auto_submitted_at')->count();

        $pending = $this->pendingEvaluationSql();
        $passed = $this->passedSql();
        $failed = $this->failedSql();

        $passedAttempts = (clone $base)
            ->whereRaw("exam_attempts.status = 'completed'")
            ->whereRaw("NOT ({$pending})")
            ->whereRaw($passed)
            ->count();

        $failedAttempts = (clone $base)
            ->whereRaw("exam_attempts.status = 'completed'")
            ->whereRaw("NOT ({$pending})")
            ->whereRaw($failed)
            ->count();

        $pendingEvaluationAttempts = (clone $base)->whereRaw($pending)->count();

        $averageScore = (clone $base)
            ->where('status', 'completed')
            ->whereNotNull('score')
            ->avg('score');

        $gradedOutcomes = $passedAttempts + $failedAttempts;

        return [
            'total_attempts' => $totalAttempts,
            'unique_students' => $uniqueStudents,
            'completed_attempts' => $completedAttempts,
            'in_progress_attempts' => $inProgressAttempts,
            'submitted_attempts' => $submittedAttempts,
            'auto_submitted_attempts' => $autoSubmittedAttempts,
            'passed_attempts' => $passedAttempts,
            'failed_attempts' => $failedAttempts,
            'pending_evaluation_attempts' => $pendingEvaluationAttempts,
            'average_score' => $averageScore === null ? null : round((float) $averageScore, 2),
            'graded_outcomes' => $gradedOutcomes,
            'pass_rate' => $gradedOutcomes > 0
                ? round(($passedAttempts / $gradedOutcomes) * 100, 2)
                : null,
        ];
    }

    /* ---------------------------------------------------------------------
     | Exam-scoped view
     | -------------------------------------------------------------------- */

    /**
     * Statistics for one examination.
     *
     * Assigned students come from the exam_students table only — students
     * who were never assigned are not part of the denominator.
     */
    public function examSummary(int $examId): array
    {
        $exam = Exam::with(['category:id,name,slug', 'department:id,name,abbreviation'])
            ->find($examId);

        if (! $exam) {
            return [];
        }

        $filters = ['exam_id' => $examId];
        $summary = $this->summary($filters);

        $assignedStudents = DB::table('exam_students')
            ->where('exam_id', $examId)
            ->where('is_active', true)
            ->distinct()
            ->count('student_id');

        $startedStudents = ExamAttempt::where('exam_id', $examId)
            ->distinct()
            ->count('user_id');

        $attempts = ExamAttempt::where('exam_id', $examId)->count();

        $distribution = $this->scoreDistribution($examId);

        return array_merge($summary, [
            'exam' => [
                'id' => (int) $exam->id,
                'title' => $exam->exam_title,
                'category_name' => $exam->category?->name,
                'department_name' => $exam->department?->name,
                'duration_minutes' => $exam->total_time !== null ? (int) $exam->total_time : null,
                'passing_percentage' => $exam->passing_percentage !== null ? (int) $exam->passing_percentage : null,
                'lifecycle_status' => $exam->lifecycle_status,
            ],
            'assigned_students' => $assignedStudents,
            'students_started' => $startedStudents,
            'students_not_attempted' => max(0, $assignedStudents - $startedStudents),
            'attempts' => $attempts,
            'score_distribution' => $distribution,
        ]);
    }

    /**
     * Score distribution of the finished attempts of one examination.
     */
    private function scoreDistribution(int $examId): array
    {
        $rows = ExamAttempt::where('exam_id', $examId)
            ->where('status', 'completed')
            ->whereNotNull('score')
            ->pluck('score');

        $buckets = [];
        for ($i = 0; $i < 10; $i++) {
            $buckets[] = [
                'label' => $i === 9 ? '90-100' : "{$i}0-" . ($i + 1) . '0',
                'min' => $i * 10,
                'max' => $i === 9 ? 100 : ($i + 1) * 10,
                'count' => 0,
            ];
        }

        foreach ($rows as $score) {
            $value = (float) $score;
            $index = (int) floor($value / 10);
            if ($index < 0) {
                $index = 0;
            }
            if ($index > 9) {
                $index = 9;
            }
            $buckets[$index]['count']++;
        }

        return $buckets;
    }

    /* ---------------------------------------------------------------------
     | Filter options
     | -------------------------------------------------------------------- */

    /**
     * The exams, departments and categories an administrator can filter by.
     *
     * Only exams that actually have attempts are listed — an exam without a
     * single attempt is not a results filter.
     */
    public function filterOptions(): array
    {
        $exams = DB::table('exams')
            ->join('exam_attempts', 'exam_attempts.exam_id', '=', 'exams.id')
            ->select('exams.id', 'exams.exam_title')
            ->distinct()
            ->orderBy('exams.exam_title')
            ->limit(500)
            ->get()
            ->map(fn ($row) => [
                'id' => (int) $row->id,
                'title' => $row->exam_title,
            ])
            ->values()
            ->all();

        $departments = Department::orderBy('name')
            ->get(['id', 'name'])
            ->map(fn (Department $department) => [
                'id' => (int) $department->id,
                'name' => $department->name,
            ])
            ->values()
            ->all();

        $categories = ExamCategory::orderBy('name')
            ->get(['id', 'name'])
            ->map(fn (ExamCategory $category) => [
                'id' => (int) $category->id,
                'name' => $category->name,
            ])
            ->values()
            ->all();

        return [
            'exams' => $exams,
            'departments' => $departments,
            'categories' => $categories,
        ];
    }
}
