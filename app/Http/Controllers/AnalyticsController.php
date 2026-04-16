<?php

namespace App\Http\Controllers;

use App\Services\AnalyticsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class AnalyticsController extends Controller
{
    private AnalyticsService $analyticsService;

    public function __construct(AnalyticsService $analyticsService)
    {
        $this->analyticsService = $analyticsService;
    }

    private function checkAdmin(): ?JsonResponse
    {
        $user = Auth::user();
        if (!$user || !$user->hasRole('admin')) {
            return response()->json([
                'success' => false,
                'message' => 'Admin access required',
            ], 403);
        }
        return null;
    }

    public function getDashboard(): JsonResponse
    {
        if ($response = $this->checkAdmin()) {
            return $response;
        }

        try {
            $data = $this->analyticsService->getDashboard();

            return response()->json([
                'success' => true,
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch dashboard analytics: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function getExamAnalytics(): JsonResponse
    {
        if ($response = $this->checkAdmin()) {
            return $response;
        }

        try {
            $data = $this->analyticsService->getExamAnalytics();

            return response()->json([
                'success' => true,
                'data' => $data,
                'insights' => $this->generateExamInsights($data),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch exam analytics: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function getQuestionAnalytics(): JsonResponse
    {
        if ($response = $this->checkAdmin()) {
            return $response;
        }

        try {
            $data = $this->analyticsService->getQuestionAnalytics();

            return response()->json([
                'success' => true,
                'data' => $data,
                'insights' => $this->generateQuestionInsights($data),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch question analytics: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function getTopicAnalytics(): JsonResponse
    {
        if ($response = $this->checkAdmin()) {
            return $response;
        }

        try {
            $data = $this->analyticsService->getTopicAnalytics();

            return response()->json([
                'success' => true,
                'data' => $data,
                'insights' => $this->generateTopicInsights($data),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch topic analytics: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function getContentAnalytics(): JsonResponse
    {
        if ($response = $this->checkAdmin()) {
            return $response;
        }

        try {
            $data = $this->analyticsService->getContentAnalytics();

            return response()->json([
                'success' => true,
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch content analytics: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function getUserAnalytics(): JsonResponse
    {
        if ($response = $this->checkAdmin()) {
            return $response;
        }

        try {
            $data = $this->analyticsService->getUserAnalytics();

            return response()->json([
                'success' => true,
                'data' => $data,
                'insights' => $this->generateUserInsights($data),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch user analytics: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function getRevenueAnalytics(): JsonResponse
    {
        if ($response = $this->checkAdmin()) {
            return $response;
        }

        try {
            $data = $this->analyticsService->getRevenueAnalytics();

            return response()->json([
                'success' => true,
                'data' => $data,
                'insights' => $this->generateRevenueInsights($data),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch revenue analytics: ' . $e->getMessage(),
            ], 500);
        }
    }

    private function generateExamInsights(array $data): array
    {
        $insights = [];

        if (!empty($data['categories'])) {
            $topCategory = $data['categories'][0] ?? null;
            if ($topCategory && $topCategory['total_attempts'] > 0) {
                $insights[] = "{$topCategory['name']} is the most popular category with {$topCategory['total_attempts']} attempts.";
            }
        }

        if (!empty($data['exams'])) {
            $topExam = $data['exams'][0] ?? null;
            if ($topExam && $topExam['total_attempts'] > 0) {
                $insights[] = "{$topExam['title']} is the most attempted exam with {$topExam['total_attempts']} attempts.";
            }
        }

        return $insights;
    }

    private function generateQuestionInsights(array $data): array
    {
        $insights = [];

        if (!empty($data['failed_questions'])) {
            $mostFailed = $data['failed_questions'][0] ?? null;
            if ($mostFailed && $mostFailed['failure_rate'] > 50) {
                $insights[] = "Question about '{$mostFailed['topic']}' has high failure rate ({$mostFailed['failure_rate']}%). Consider adding explanations.";
            }
        }

        if (!empty($data['easy_questions'])) {
            $mostEasy = $data['easy_questions'][0] ?? null;
            if ($mostEasy && $mostEasy['success_rate'] > 90) {
                $insights[] = "Questions about '{$mostEasy['topic']}' have high success rate ({$mostEasy['success_rate']}%). Good for building confidence.";
            }
        }

        return $insights;
    }

    private function generateTopicInsights(array $data): array
    {
        $insights = [];

        if (!empty($data['weak_topics'])) {
            $weakTopic = $data['weak_topics'][0] ?? null;
            if ($weakTopic && $weakTopic['failure_rate'] > 40) {
                $insights[] = "Topic '{$weakTopic['name']}' needs attention with {$weakTopic['failure_rate']}% failure rate. Add more practice questions.";
            }
        }

        if (!empty($data['strong_topics'])) {
            $strongTopic = $data['strong_topics'][0] ?? null;
            if ($strongTopic && $strongTopic['success_rate'] > 80) {
                $insights[] = "Topic '{$strongTopic['name']}' shows strong performance ({$strongTopic['success_rate']}% success). Great for student confidence.";
            }
        }

        return $insights;
    }

    private function generateUserInsights(array $data): array
    {
        $insights = [];

        $premiumPercentage = $data['premium_percentage'] ?? 0;
        if ($premiumPercentage < 10) {
            $insights[] = "Low conversion rate ({$premiumPercentage}%). Consider promotional offers to convert free users to premium.";
        } elseif ($premiumPercentage > 50) {
            $insights[] = "Strong premium adoption ({$premiumPercentage}%). High user value perception.";
        }

        return $insights;
    }

    private function generateRevenueInsights(array $data): array
    {
        $insights = [];

        $totalRevenue = $data['total_revenue'] ?? 0;
        if ($totalRevenue > 0) {
            $insights[] = "Total revenue: ETB " . number_format($totalRevenue, 2);
        }

        $pending = $data['pending_payments'] ?? 0;
        if ($pending > 0) {
            $insights[] = "ETB " . number_format($pending, 2) . " in pending payments awaiting approval.";
        }

        return $insights;
    }
}
