<?php

namespace App\Http\Controllers\Api\V1\QuizEngine;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\Exam;
use App\Models\ExamCategory;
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
     * Full admin view of a single quiz: configuration, league, source exam
     * provenance and the persisted question set (position + points).
     */
    public function show(Request $request, Quiz $quiz): JsonResponse
    {
        try {
            $quiz->load(['league', 'sourceExam', 'quizQuestions.question']);

            return $this->successResponse([
                'id' => $quiz->id,
                'title' => $quiz->title,
                'description' => $quiz->description,
                'status' => $quiz->status,
                'published_at' => $quiz->published_at?->toIso8601String(),
                'expires_at' => $quiz->expires_at?->toIso8601String(),
                'duration_minutes' => $quiz->duration_minutes,
                'league_id' => $quiz->league_id,
                'league' => $quiz->league ? [
                    'id' => $quiz->league->id,
                    'name' => $quiz->league->name,
                    'slug' => $quiz->league->slug,
                    'tier_order' => $quiz->league->tier_order,
                    'icon' => $quiz->league->icon,
                ] : null,
                'source_exam_id' => $quiz->source_exam_id,
                'source_exam' => $quiz->sourceExam ? [
                    'id' => $quiz->sourceExam->id,
                    'exam_title' => $quiz->sourceExam->exam_title,
                ] : null,
                // Deterministic: order by position (never rely on PK order).
                'questions' => $quiz->quizQuestions
                    ->sortBy('position')
                    ->values()
                    ->map(fn (QuizQuestion $pq) => [
                        'question_id' => $pq->question_id,
                        'position' => $pq->position,
                        'points' => $pq->points,
                        'question_text' => $pq->question?->question_text,
                        'question_type' => $pq->question?->question_type,
                    ]),
                'attempts_count' => $quiz->attempts()->count(),
            ], 'Quiz detail');
        } catch (\Throwable $e) {
            return $this->engineErrorResponse($e);
        }
    }

    /**
     * Edits a DRAFT quiz's quiz-specific configuration: title, description,
     * duration_minutes and league assignment. Published/expired/archived
     * quizzes are immutable — the question set is owned by the source exam
     * and is re-synced at creation time, not here.
     */
    public function update(Request $request, Quiz $quiz): JsonResponse
    {
        try {
            if ($quiz->status !== Quiz::STATUS_DRAFT) {
                throw new QuizEngineException('QUIZ_NOT_PUBLISHABLE', 422);
            }

            $validated = $request->validate([
                'title' => 'sometimes|required|string|max:255',
                'description' => 'nullable|string',
                'duration_minutes' => 'sometimes|required|integer|min:1|max:6000',
                'league_id' => 'nullable|exists:leagues,id',
                'starts_at' => 'nullable|date',
                'availability_hours' => 'nullable|integer|min:1|max:8760',
            ]);

            $quiz->update($validated);

            return $this->successResponse([
                'id' => $quiz->id,
                'title' => $quiz->title,
                'description' => $quiz->description,
                'status' => $quiz->status,
                'duration_minutes' => $quiz->duration_minutes,
                'league_id' => $quiz->league_id,
            ], 'Quiz updated');
        } catch (ValidationException $e) {
            return $this->validationErrorResponse($e->errors());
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
                'starts_at' => 'nullable|date',
                'availability_hours' => 'nullable|integer|min:1|max:8760',
            ]);

            // The source exam must be a Quiz-category exam — the canonical
            // Exam → Question architecture stays the single question source.
            $sourceExam = Exam::with('category')->findOrFail($validated['source_exam_id']);
            if (! $sourceExam->category || ! $sourceExam->category->isQuizCategory()) {
                throw new QuizEngineException('SOURCE_EXAM_NOT_QUIZ_CATEGORY', 422);
            }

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
                'starts_at' => $validated['starts_at'] ?? null,
                'availability_hours' => $validated['availability_hours'] ?? 24,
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

    /**
     * POST /quiz-engine/admin/quizzes/{quiz}/reactivate — reopens an expired
     * quiz with a fresh availability window. History (attempts, XP, boards)
     * is preserved; the service rejects non-expired quizzes.
     */
    public function reactivate(Request $request, Quiz $quiz): JsonResponse
    {
        try {
            $quiz = $this->engine->reactivate($quiz, $request->user()->id);

            return $this->successResponse([
                'id' => $quiz->id,
                'status' => $quiz->status,
                'published_at' => $quiz->published_at?->toIso8601String(),
                'expires_at' => $quiz->expires_at?->toIso8601String(),
                'league_id' => $quiz->league_id,
            ], 'Quiz reactivated');
        } catch (\Throwable $e) {
            return $this->engineErrorResponse($e);
        }
    }

    /**
     * Archives a published or expired quiz. Archived quizzes are hidden from
     * students (assertQuizAvailable only accepts status=published). Drafts
     * should be deleted, not archived. Idempotent: archiving an already-
     * archived quiz is a successful no-op so retries never 422.
     */
    public function archive(Request $request, Quiz $quiz): JsonResponse
    {
        try {
            // Idempotent: archiving an already-archived quiz is a successful
            // no-op so client retries never 422.
            if ($quiz->status !== Quiz::STATUS_ARCHIVED
                && !in_array($quiz->status, [Quiz::STATUS_PUBLISHED, Quiz::STATUS_EXPIRED], true)) {
                throw new QuizEngineException('QUIZ_NOT_PUBLISHABLE', 422);
            }

            if ($quiz->status !== Quiz::STATUS_ARCHIVED) {
                $quiz->update(['status' => Quiz::STATUS_ARCHIVED]);
            }

            return $this->successResponse([
                'id' => $quiz->id,
                'status' => $quiz->status,
            ], 'Quiz archived');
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