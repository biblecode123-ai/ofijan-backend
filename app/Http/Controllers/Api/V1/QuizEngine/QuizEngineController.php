<?php

namespace App\Http\Controllers\Api\V1\QuizEngine;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\QuizEngine\Attempt;
use App\Models\QuizEngine\Quiz;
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
                ->orderByDesc('published_at')
                ->get()
                ->map(fn (Quiz $quiz) => [
                    'id' => $quiz->id,
                    'title' => $quiz->title,
                    'description' => $quiz->description,
                    'duration_minutes' => $quiz->duration_minutes,
                    'expires_at' => $quiz->expires_at?->toIso8601String(),
                    // The availability window is a 24h publish window. The
                    // frontend MUST render this countdown from backend time
                    // only (expires_at + server_time), never the local clock.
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
}