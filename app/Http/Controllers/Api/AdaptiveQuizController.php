<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AdaptiveQuiz;
use App\Services\AdaptiveQuizService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdaptiveQuizController extends Controller
{
    public function __construct(
        protected AdaptiveQuizService $quizService
    ) {}

    /**
     * Generate an adaptive quiz weighted toward weak areas.
     */
    public function generate(Request $request): JsonResponse
    {
        $request->validate([
            'size' => 'nullable|integer|in:5,10,20',
            'topic_id' => 'nullable|exists:topics,id',
            'course_id' => 'nullable|exists:courses,id',
            'study_plan_task_id' => 'nullable|exists:study_plan_tasks,id',
        ]);

        $studentId = auth()->id();
        $size = $request->input('size', 10);

        $result = $this->quizService->generateAdaptiveQuiz(
            studentId: $studentId,
            size: $size,
            taskId: $request->input('study_plan_task_id'),
            courseId: $request->input('course_id'),
            topicId: $request->input('topic_id'),
        );

        if (!$result) {
            return response()->json([
                'success' => false,
                'message' => 'No questions available for this criteria',
            ], 404);
        }

        $quiz = AdaptiveQuiz::create([
            'student_id' => $studentId,
            'study_plan_task_id' => $request->input('study_plan_task_id'),
            'size' => $result['size'],
            'status' => 'pending',
            'weak_topics' => $result['weak_topics'],
            'topic_distribution' => $result['topic_distribution'],
        ]);

        $questions = $result['questions']->map(fn($q) => [
            'id' => $q->id,
            'question_text' => $q->question_text,
            'question_type' => $q->question_type,
            'topic_id' => $q->topic_id,
            'options' => $q->options()->select('id', 'question_id', 'option_text')->get(),
        ]);

        return response()->json([
            'success' => true,
            'data' => [
                'quiz' => $quiz,
                'questions' => $questions,
                'weak_topics' => $result['weak_topics'],
            ],
        ], 201);
    }

    /**
     * Submit answers for an adaptive quiz.
     */
    public function submit(Request $request, int $quizId): JsonResponse
    {
        $quiz = AdaptiveQuiz::findOrFail($quizId);

        if ($quiz->student_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if ($quiz->status === 'completed') {
            return response()->json(['message' => 'Quiz already submitted'], 400);
        }

        $result = $this->quizService->recordQuizResult($quiz, $request->input('answers', []), auth()->id());

        return response()->json([
            'success' => true,
            'message' => 'Quiz submitted successfully',
            'data' => $result,
        ]);
    }

    /**
     * Get adaptive quiz result.
     */
    public function result(int $quizId): JsonResponse
    {
        $quiz = AdaptiveQuiz::with('answers.question.options')->findOrFail($quizId);

        if ($quiz->student_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'quiz' => $quiz,
                'percentage' => $quiz->size > 0 ? round(($quiz->score / $quiz->size) * 100, 2) : 0,
            ],
        ]);
    }

    /**
     * Get weak topics for the authenticated student.
     */
    public function weakTopics(): JsonResponse
    {
        $weakTopics = $this->quizService->getWeakTopics(auth()->id());

        return response()->json([
            'success' => true,
            'data' => $weakTopics,
        ]);
    }

    /**
     * Get quiz history for the authenticated student.
     */
    public function history(Request $request): JsonResponse
    {
        $history = $this->quizService->getQuizHistory(auth()->id(), $request->get('per_page', 20));

        return response()->json([
            'success' => true,
            'data' => $history,
        ]);
    }

    /**
     * Get improvement analytics.
     */
    public function analytics(): JsonResponse
    {
        $analytics = $this->quizService->getImprovementAnalytics(auth()->id());

        return response()->json([
            'success' => true,
            'data' => $analytics,
        ]);
    }
}
