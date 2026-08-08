<?php

namespace App\Http\Controllers\Api\V1\QuizEngine;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\QuizEngine\Quiz;
use App\Models\QuizEngine\QuizQuestion;
use App\Services\QuizEngine\Exceptions\QuizEngineException;
use App\Services\QuizEngine\QuizEngineService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Admin management of quiz lifecycle. All routes guarded by role:admin.
 */
class AdminQuizController extends BaseController
{
    use HandlesQuizErrors;

    public function __construct(protected QuizEngineService $engine)
    {
    }

    public function index(): JsonResponse
    {
        try {
            $quizzes = Quiz::withCount('attempts')->orderByDesc('created_at')->get();

            return $this->successResponse($quizzes, 'Quiz list');
        } catch (\Throwable $e) {
            return $this->engineErrorResponse($e);
        }
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'duration_minutes' => 'required|integer|min:1|max:6000',
                'question_ids' => 'required|array|min:1',
                'question_ids.*' => 'required|integer|distinct',
                'league_id' => 'nullable|exists:leagues,id',
            ]);

            $quiz = Quiz::create([
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'status' => Quiz::STATUS_DRAFT,
                'duration_minutes' => $validated['duration_minutes'],
                'created_by' => $request->user()->id,
                'league_id' => $validated['league_id'] ?? null,
            ]);

            foreach (array_values(array_unique($validated['question_ids'])) as $position => $questionId) {
                QuizQuestion::create([
                    'quiz_id' => $quiz->id,
                    'question_id' => $questionId,
                    'position' => $position,
                ]);
            }

            return $this->createdResponse($quiz->load('quizQuestions'), 'Quiz created');
        } catch (\Throwable $e) {
            return $this->engineErrorResponse($e);
        }
    }

    public function publish(Request $request, Quiz $quiz): JsonResponse
    {
        try {
            $quiz = $this->engine->publish($quiz, $request->user()->id);

            return $this->successResponse([
                'id' => $quiz->id,
                'status' => $quiz->status,
                'published_at' => $quiz->published_at?->toIso8601String(),
                'expires_at' => $quiz->expires_at?->toIso8601String(),
            ], 'Quiz published');
        } catch (\Throwable $e) {
            return $this->engineErrorResponse($e);
        }
    }

    public function destroy(Request $request, Quiz $quiz): JsonResponse
    {
        try {
            if ($quiz->status !== Quiz::STATUS_DRAFT) {
                throw new QuizEngineException('QUIZ_NOT_PUBLISHABLE', 422);
            }
            $quiz->delete();

            return $this->successResponse(null, 'Quiz deleted');
        } catch (\Throwable $e) {
            return $this->engineErrorResponse($e);
        }
    }
}