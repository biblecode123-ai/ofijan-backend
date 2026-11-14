<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\ExamAttempt;
use App\Models\Question;
use App\Models\StudentAnswer;
use App\Services\AdminResultsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Administrator results dashboard.
 *
 * Every route is protected by `auth:sanctum` + `role:admin`; the controller
 * repeats the role check so the endpoints stay closed even if a route is
 * mounted without the middleware.
 *
 * The scores, marks, pass mark and outcome are produced by the server from
 * the persisted attempt records. No endpoint in this controller accepts a
 * score, a mark or an outcome from the client.
 */
class AdminResultsController extends BaseController
{
    public function __construct(private AdminResultsService $results)
    {
    }

    /**
     * GET /admin/results — a filtered, paginated list of examination attempts.
     */
    public function index(Request $request): JsonResponse
    {
        if (! $this->isAdmin($request)) {
            return $this->forbiddenResponse('Administrator access is required.');
        }

        $filters = $this->results->normaliseFilters($request->query());

        $perPage = (int) $request->query('per_page', 25);
        $perPage = min(max($perPage, 5), 100);

        $page = max((int) $request->query('page', 1), 1);

        $paginator = $this->results->sortedAttemptQuery($filters)
            ->paginate($perPage, ['*'], 'page', $page);

        return $this->successResponse([
            'results' => $this->results->rows($paginator->getCollection()),
            'current_page' => $paginator->currentPage(),
            'per_page' => $paginator->perPage(),
            'total' => $paginator->total(),
            'last_page' => $paginator->lastPage(),
            'summary' => $this->results->summary($filters),
        ], 'Results retrieved successfully.');
    }

    /**
     * GET /admin/results/summary — the summary cards for the same filters.
     */
    public function summary(Request $request): JsonResponse
    {
        if (! $this->isAdmin($request)) {
            return $this->forbiddenResponse('Administrator access is required.');
        }

        $filters = $this->results->normaliseFilters($request->query());

        return $this->successResponse($this->results->summary($filters));
    }

    /**
     * GET /admin/results/options — the exams, departments and categories an
     * administrator can filter by.
     */
    public function options(Request $request): JsonResponse
    {
        if (! $this->isAdmin($request)) {
            return $this->forbiddenResponse('Administrator access is required.');
        }

        return $this->successResponse($this->results->filterOptions());
    }

    /**
     * GET /admin/results/exams/{exam} — the exam-scoped results view.
     */
    public function examSummary(Request $request, int $exam): JsonResponse
    {
        if (! $this->isAdmin($request)) {
            return $this->forbiddenResponse('Administrator access is required.');
        }

        $summary = $this->results->examSummary($exam);

        if ($summary === []) {
            return $this->notFoundResponse('Examination not found.');
        }

        return $this->successResponse($summary);
    }

    /**
     * GET /admin/results/{attempt} — the full result of a single attempt.
     */
    public function show(Request $request, int $attempt): JsonResponse
    {
        if (! $this->isAdmin($request)) {
            return $this->forbiddenResponse('Administrator access is required.');
        }

        $model = ExamAttempt::with([
            'user:id,name,email,department_id,phone_number',
            'user.department:id,name,abbreviation',
            'exam:id,exam_title,category_id,department_id,total_time,passing_percentage,active_from,active_until,lifecycle_status,created_by',
            'exam.category:id,name,slug',
            'exam.department:id,name,abbreviation',
            'examMode:id,name',
        ])->find($attempt);

        if (! $model) {
            return $this->notFoundResponse('Exam attempt not found.');
        }

        $row = $this->results->rows([$model])[0];

        return $this->successResponse([
            'result' => $row,
            'question_review' => $this->questionReview($model),
        ], 'Result retrieved successfully.');
    }

    /**
     * The question-by-question review of an attempt.
     *
     * Administrators may see the answer key; the student-facing endpoint
     * keeps the release rules of the examination untouched.
     */
    private function questionReview(ExamAttempt $attempt): array
    {
        $examQuestions = DB::table('exam_questions')
            ->where('exam_id', $attempt->exam_id)
            ->orderBy('order_number')
            ->get(['question_id', 'order_number', 'points']);

        if ($examQuestions->isEmpty()) {
            return [];
        }

        $questionIds = $examQuestions->pluck('question_id')->map(fn ($id) => (int) $id)->all();

        $questions = Question::with(['options'])
            ->whereIn('id', $questionIds)
            ->get()
            ->keyBy('id');

        $answers = StudentAnswer::with('selectedOption')
            ->where('attempt_id', $attempt->id)
            ->get()
            ->keyBy('question_id');

        $review = [];

        foreach ($examQuestions as $examQuestion) {
            $questionId = (int) $examQuestion->question_id;
            $question = $questions->get($questionId);

            if (! $question) {
                continue; // The question was removed from the exam after the attempt.
            }

            $answer = $answers->get($questionId);
            $maxPoints = (int) ($examQuestion->points ?? $question->points ?? 1);
            $correctOption = $question->options->firstWhere('is_correct', true);

            $review[] = [
                'question_id' => $questionId,
                'question_number' => (int) $examQuestion->order_number,
                'question_text' => $question->question_text,
                'question_type' => $question->question_type,
                'question_image' => $question->question_image,
                'max_points' => $maxPoints,
                'awarded_points' => $answer !== null ? (int) ($answer->points ?? 0) : 0,
                'requires_manual_grading' => in_array(
                    $question->question_type,
                    AdminResultsService::MANUAL_QUESTION_TYPES,
                    true
                ),
                'graded_at' => $answer?->graded_at?->toDateTimeString(),
                'graded_by' => $answer?->graded_by !== null ? (int) $answer->graded_by : null,
                'grading_notes' => $answer?->metadata['grading_notes'] ?? null,
                'student_answer' => [
                    'selected_option_id' => $answer?->selected_option_id,
                    'selected_option_text' => $answer?->selectedOption?->option_text,
                    'answer_text' => $answer?->answer_text,
                    'is_correct' => $answer?->is_correct,
                    'time_spent_seconds' => $answer?->time_taken_seconds,
                    'answered_at' => $answer?->answered_at?->toDateTimeString(),
                    'answer_status' => $this->answerStatus($answer),
                ],
                'correct_answer' => [
                    'option_id' => $correctOption?->id,
                    'option_text' => $correctOption?->option_text,
                ],
                'options' => $question->options->map(fn ($option) => [
                    'id' => $option->id,
                    'text' => $option->option_text,
                    'is_correct' => (bool) $option->is_correct,
                ])->values(),
                'explanation' => $question->explanation,
            ];
        }

        return $review;
    }

    private function answerStatus(?StudentAnswer $answer): string
    {
        if ($answer === null) {
            return 'unanswered';
        }

        return $answer->is_correct ? 'correct' : 'incorrect';
    }

    /**
     * Defense in depth: the routes already carry `role:admin`.
     */
    private function isAdmin(Request $request): bool
    {
        $user = $request->user();

        return $user !== null && method_exists($user, 'hasRole') && $user->hasRole('admin');
    }
}
