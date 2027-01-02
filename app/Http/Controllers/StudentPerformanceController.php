<?php

namespace App\Http\Controllers;

use App\Services\StudentPerformanceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class StudentPerformanceController extends Controller
{
    private StudentPerformanceService $performanceService;

    public function __construct(StudentPerformanceService $performanceService)
    {
        $this->performanceService = $performanceService;
    }

    public function getMyPerformance(): JsonResponse
    {
        $user = Auth::user();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Authentication required',
            ], 401);
        }

        try {
            $data = $this->performanceService->getPerformance($user->id);

            return response()->json([
                'success' => true,
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch performance: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function getStudentPerformance(int $studentId): JsonResponse
    {
        $user = Auth::user();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Authentication required',
            ], 401);
        }

        if (!$user->hasRole('admin') && !$user->hasRole('teacher')) {
            return response()->json([
                'success' => false,
                'message' => 'Admin or teacher access required',
            ], 403);
        }

        try {
            $data = $this->performanceService->getPerformance($studentId);

            return response()->json([
                'success' => true,
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch student performance: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function getMyChallengeQuestions(string $mode = 'weak_topics'): JsonResponse
    {
        $user = Auth::user();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Authentication required',
            ], 401);
        }

        if (!in_array($mode, ['global', 'weak_topics', 'mixed'])) {
            $mode = 'weak_topics';
        }

        try {
            $challengeQuestions = $this->performanceService->getChallengeQuestions($user->id, $mode);

            return response()->json([
                'success' => true,
                'data' => [
                    'mode' => $mode,
                    'challenge_questions' => $challengeQuestions,
                    'total_questions' => count($challengeQuestions),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch challenge questions: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function searchMyTopicPerformance(): JsonResponse
    {
        $user = Auth::user();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Authentication required',
            ], 401);
        }

        $searchTerm = request('q', '');
        
        if (strlen($searchTerm) < 2) {
            return response()->json([
                'success' => false,
                'message' => 'Search term must be at least 2 characters',
            ], 400);
        }

        try {
            $results = $this->performanceService->searchTopicPerformance($user->id, $searchTerm);

            return response()->json([
                'success' => true,
                'data' => [
                    'search_term' => $searchTerm,
                    'results' => $results,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to search topics: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function getQuestionTypeAnalysis(): JsonResponse
    {
        $user = Auth::user();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Authentication required',
            ], 401);
        }

        try {
            $data = $this->performanceService->getPerformance($user->id);

            return response()->json([
                'success' => true,
                'data' => $data['question_type_analysis'],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch question type analysis: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Legacy GET /api/student/performance.
     *
     * Keeps the old response shape but uses the same answer rules and
     * department scope as GET /api/v1/student/performance, so old and new
     * clients cannot see different numbers for the same student.
     */
    public function getPerformanceOverview(): JsonResponse
    {
        $user = Auth::user();
        if (!$user) return response()->json(['message' => 'Unauthorized'], 401);

        try {
            $performance = $this->performanceService->getPerformance($user->id);
            $overall = $performance['overall_performance'] ?? [];

            return response()->json([
                'success' => true,
                'data' => [
                    'total_questions' => (int) ($overall['total_questions_attempted'] ?? 0),
                    'correct_answers' => (int) ($overall['correct_answers'] ?? 0),
                    'wrong_answers' => (int) ($overall['wrong_answers'] ?? 0),
                    'mastery_score' => round((float) ($overall['accuracy_percentage'] ?? 0), 2),
                ],
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch performance: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Legacy GET /api/student/performance/topics.
     *
     * Maps the canonical topic analysis into the old topic-performance shape.
     */
    public function getPerformanceTopics(): JsonResponse
    {
        $user = Auth::user();
        if (!$user) return response()->json(['message' => 'Unauthorized'], 401);

        try {
            $performance = $this->performanceService->getPerformance($user->id);
            $topics = array_map(function ($topic) {
                return [
                    'topic_id' => $topic['topic_id'],
                    'total_questions' => (int) $topic['total_attempted'],
                    'correct_answers' => (int) $topic['correct_answers'],
                    'wrong_answers' => (int) $topic['wrong_answers'],
                    'mastery_score' => round((float) $topic['accuracy_percentage'], 2),
                    'course_id' => $topic['course_id'] ?? null,
                    'course_name' => $topic['course_name'] ?? null,
                    'topic' => [
                        'id' => $topic['topic_id'],
                        'topic_name' => $topic['topic_name'],
                    ],
                ];
            }, $performance['topic_analysis'] ?? []);

            return response()->json([
                'success' => true,
                'data' => $topics,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch performance topics: ' . $e->getMessage(),
            ], 500);
        }
    }
}
