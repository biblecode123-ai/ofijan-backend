<?php

namespace App\Http\Controllers\Api\V1\QuizEngine;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\QuizEngine\Answer;
use App\Models\QuizEngine\Attempt;
use App\Models\QuizEngine\Quiz;
use App\Models\QuizEngine\Streak;
use App\Models\QuizEngine\XpAward;
use App\Services\QuizEngine\QuizEngineService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Student-facing quiz engine endpoints.
 */
class QuizEngineController extends BaseController
{
    use HandlesQuizErrors;

    public function __construct(protected QuizEngineService $engine)
    {
    }

    /**
     * List currently available (published, not yet expired) quizzes.
     */
    public function index(): JsonResponse
    {
        try {
            $serverTime = now();
            $quizzes = Quiz::where('status', Quiz::STATUS_PUBLISHED)
                ->where('expires_at', '>', now())
                // A quiz with a future starts_at is not yet available to
                // students (isAvailable() enforces the same rule at start).
                ->where(function ($q) {
                    $q->whereNull('starts_at')->orWhere('starts_at', '<=', now());
                })
                ->orderByDesc('published_at')
                ->get()
                ->map(fn (Quiz $quiz) => [
                    'id' => $quiz->id,
                    'title' => $quiz->title,
                    'description' => $quiz->description,
                    'duration_minutes' => $quiz->duration_minutes,
                    'starts_at' => $quiz->starts_at?->toIso8601String(),
                    'expires_at' => $quiz->expires_at?->toIso8601String(),
                    'availability_hours' => $quiz->availability_hours,
                    // Availability window countdown. The frontend MUST render
                    // this from backend time only (server_time), never the
                    // local clock.
                    'server_time' => $serverTime->toIso8601String(),
                    'remaining_availability' => $quiz->expires_at
                        ? max(0, (int) $quiz->expires_at->diffInSeconds($serverTime))
                        : 0,
                    'total_questions' => $quiz->quizQuestions()->count(),
                ]);

            return $this->successResponse($quizzes, 'Available quizzes');
        } catch (\Throwable $e) {
            return $this->engineErrorResponse($e);
        }
    }

    /**
     * POST /quizzes/{quiz}/start — starts or resumes the student's attempt.
     */
    public function start(Request $request, Quiz $quiz): JsonResponse
    {
        try {
            $this->engine->assertQuizAvailable($quiz);
            $attempt = $this->engine->startAttempt($quiz, $request->user()->id);

            return $this->successResponse($this->engine->attemptView($attempt), 'Quiz attempt started');
        } catch (\Throwable $e) {
            return $this->engineErrorResponse($e);
        }
    }

    /**
     * POST /quizzes/{quiz}/resume — returns the student's latest attempt for a quiz.
     */
    public function resume(Request $request, Quiz $quiz): JsonResponse
    {
        try {
            $attempt = Attempt::where('quiz_id', $quiz->id)
                ->where('student_id', $request->user()->id)
                ->orderByDesc('started_at')
                ->firstOrFail();

            $this->engine->assertOwnership($attempt, $request->user()->id);
            $this->engine->expireIfNecessary($attempt);

            return $this->successResponse($this->engine->attemptView($attempt), 'Attempt loaded');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // Nothing to resume yet — tell the client to start the quiz instead
            // of surfacing an opaque INTERNAL_ERROR (500).
            return response()->json([
                'success' => false,
                'message' => 'ATTEMPT_NOT_FOUND',
                'error' => 'No attempt found for this quiz. Start the quiz first.',
                'data' => null,
            ], 404);
        } catch (\Throwable $e) {
            return $this->engineErrorResponse($e);
        }
    }

    /**
     * GET /attempts/{attempt} — authoritative attempt state + timer data.
     */
    public function attempt(Request $request, Attempt $attempt): JsonResponse
    {
        try {
            $this->engine->assertOwnership($attempt, $request->user()->id);
            $this->engine->expireIfNecessary($attempt);

            return $this->successResponse($this->engine->attemptView($attempt), 'Attempt loaded');
        } catch (\Throwable $e) {
            return $this->engineErrorResponse($e);
        }
    }

    /**
     * POST /attempts/{attempt}/answers — submit a single answer.
     */
    public function answer(Request $request, Attempt $attempt): JsonResponse
    {
        try {
            $validated = $request->validate([
                'question_id' => 'required|integer',
                'selected_option_id' => 'required|integer',
            ]);

            $answer = $this->engine->saveAnswer(
                $attempt,
                (int) $validated['question_id'],
                (int) $validated['selected_option_id'],
                $request->user()->id
            );

            return $this->successResponse([
                'attempt_id' => $answer->attempt_id,
                'question_id' => $answer->question_id,
                'selected_option_id' => $answer->selected_option_id,
                'is_correct' => $answer->is_correct,
            ], 'Answer saved');
        } catch (\Throwable $e) {
            return $this->engineErrorResponse($e);
        }
    }

    /**
     * POST /attempts/{attempt}/submit — finalizes the attempt (idempotent).
     */
    public function submit(Request $request, Attempt $attempt): JsonResponse
    {
        try {
            $attempt = $this->engine->submitAttempt($attempt, $request->user()->id);

            return $this->successResponse(
                $this->engine->result($attempt, $request->user()->id),
                $attempt->status === Attempt::STATUS_EXPIRED
                    ? 'Attempt expired and submitted'
                    : 'Attempt submitted successfully'
            );
        } catch (\Throwable $e) {
            return $this->engineErrorResponse($e);
        }
    }

    /**
     * GET /attempts/{attempt}/result — final result payload.
     */
    public function result(Request $request, Attempt $attempt): JsonResponse
    {
        try {
            return $this->successResponse($this->engine->result($attempt, $request->user()->id), 'Attempt result');
        } catch (\Throwable $e) {
            return $this->engineErrorResponse($e);
        }
    }

    /**
     * GET /quiz-engine/history — paginated list of the student's finalised
     * attempts (submitted/expired only), newest first. Ownership is enforced
     * server-side by scoping to the authenticated student; per_page is capped.
     */
    public function history(Request $request): JsonResponse
    {
        try {
            $userId = $request->user()->id;
            $perPage = min(50, max(1, (int) $request->input('per_page', 20)));

            $attempts = Attempt::with('quiz')
                ->where('student_id', $userId)
                ->whereIn('status', [Attempt::STATUS_SUBMITTED, Attempt::STATUS_EXPIRED])
                ->orderByDesc('submitted_at')
                ->paginate($perPage);

            $history = $attempts->getCollection()->map(function (Attempt $attempt) {
                $submittedAt = $attempt->submitted_at ?? $attempt->updated_at;

                return [
                    'attempt_id' => $attempt->id,
                    'quiz_id' => $attempt->quiz_id,
                    'quiz_title' => $attempt->quiz?->title,
                    'status' => $attempt->status,
                    'score' => (float) $attempt->score,
                    'percentage' => (float) $attempt->percentage,
                    'total_questions' => (int) ($attempt->total_questions ?? 0),
                    'submitted_at' => $submittedAt?->toIso8601String(),
                    'time_used_seconds' => $attempt->started_at
                        ? max(0, (int) $attempt->started_at->diffInSeconds($submittedAt))
                        : 0,
                ];
            })->values();

            return $this->successResponse([
                'history' => $history,
                'meta' => [
                    'current_page' => $attempts->currentPage(),
                    'last_page' => $attempts->lastPage(),
                    'total' => $attempts->total(),
                    'per_page' => $attempts->perPage(),
                ],
            ], 'Quiz history');
        } catch (\Throwable $e) {
            return $this->engineErrorResponse($e);
        }
    }

    /**
     * GET /quiz-engine/stats — the student's own aggregate quiz statistics.
     * All values are computed server-side from the quiz-engine tables; the
     * client never supplies numbers.
     */
    public function stats(Request $request): JsonResponse
    {
        try {
            $userId = $request->user()->id;

            $attemptIds = Attempt::where('student_id', $userId)
                ->whereIn('status', [Attempt::STATUS_SUBMITTED, Attempt::STATUS_EXPIRED])
                ->pluck('id');

            $answerStats = Answer::whereIn('attempt_id', $attemptIds)
                ->selectRaw('COUNT(*) as total_answered')
                ->selectRaw('SUM(CASE WHEN is_correct THEN 1 ELSE 0 END) as correct_answers')
                ->first();

            $answered = (int) ($answerStats->total_answered ?? 0);
            $correct = (int) ($answerStats->correct_answers ?? 0);
            $streak = Streak::where('user_id', $userId)->first();

            return $this->successResponse([
                'quizzes_completed' => $attemptIds->count(),
                'questions_answered' => $answered,
                'correct_answers' => $correct,
                'incorrect_answers' => max(0, $answered - $correct),
                'overall_accuracy' => $answered > 0 ? round(($correct / $answered) * 100, 2) : 0.0,
                'total_points_earned' => (int) XpAward::where('user_id', $userId)->sum('total_xp'),
                'current_streak' => (int) ($streak?->current_streak ?? 0),
                'best_streak' => (int) ($streak?->longest_streak ?? 0),
            ], 'Quiz statistics');
        } catch (\Throwable $e) {
            return $this->engineErrorResponse($e);
        }
    }
}