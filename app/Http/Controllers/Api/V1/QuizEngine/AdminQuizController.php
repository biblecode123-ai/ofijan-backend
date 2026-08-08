<?php

namespace App\Http\Controllers\Api\V1\QuizEngine;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\ExamQuestion;
use App\Models\QuizEngine\Quiz;
use App\Models\QuizEngine\QuizQuestion;
use App\Services\QuizEngine\Exceptions\QuizEngineException;
use App\Services\QuizEngine\QuizEngineService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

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

    /**
     * Design v2: a quiz is created from an existing exam. The question set
     * and per-question points are copied from the exam_questions pivot
     * (ordered by order_number) — the admin never hand-picks question_ids.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'duration_minutes' => 'required|integer|min:1|max:6000',
                'source_exam_id' => 'required|exists:exams,id',
                'league_id' => 'nullable|exists:leagues,id',
            ]);

            $pivotQuestions = ExamQuestion::where('exam_id', $validated['source_exam_id'])
                ->orderBy('order_number')
                ->get();

            if ($pivotQuestions->isEmpty()) {
                throw new QuizEngineException('QUIZ_HAS_NO_QUESTIONS', 422);
            }

            $quiz = Quiz::create([
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'status' => Quiz::STATUS_DRAFT,
                'duration_minutes' => $validated['duration_minutes'],
                'created_by' => $request->user()->id,
                'league_id' => $validated['league_id'] ?? null,
                'source_exam_id' => $validated['source_exam_id'],
            ]);

            foreach ($pivotQuestions as $position => $eq) {
                QuizQuestion::create([
                    'quiz_id' => $quiz->id,
                    'question_id' => $eq->question_id,
                    'position' => $eq->order_number ?? $position,
                    'points' => $eq->points ?? 1,
                ]);
            }

            return $this->createdResponse($quiz->load('quizQuestions'), 'Quiz created');
        } catch (ValidationException $e) {
            return $this->validationErrorResponse($e->errors());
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
                // Auto-assigned at publish when no league_id was provided:
                // XP-weighted question difficulty, else the creator's league.
                'league_id' => $quiz->league_id,
                'league' => $quiz->league ? [
                    'id' => $quiz->league->id,
                    'name' => $quiz->league->name,
                    'slug' => $quiz->league->slug,
                    'tier_order' => $quiz->league->tier_order,
                    'icon' => $quiz->league->icon,
                ] : null,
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