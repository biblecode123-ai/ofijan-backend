<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\StudentAnalyticsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StudentAnalyticsController extends Controller
{
    public function __construct(
        protected StudentAnalyticsService $analyticsService
    ) {}

    /**
     * Get comprehensive analytics for the authenticated student.
     */
    public function overview(): JsonResponse
    {
        $analytics = $this->analyticsService->getStudentAnalytics(auth()->id());

        return response()->json([
            'success' => true,
            'data' => $analytics,
        ]);
    }

    /**
     * Get quiz summary.
     */
    public function quizSummary(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $this->analyticsService->getQuizSummary(auth()->id()),
        ]);
    }

    /**
     * Get study session summary.
     */
    public function studySummary(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $this->analyticsService->getStudySummary(auth()->id()),
        ]);
    }

    /**
     * Get topic mastery breakdown.
     */
    public function topicMastery(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $this->analyticsService->getTopicMasterySummary(auth()->id()),
        ]);
    }

    /**
     * Get weak and strong areas.
     */
    public function areas(): JsonResponse
    {
        $studentId = auth()->id();

        return response()->json([
            'success' => true,
            'data' => [
                'weak' => $this->analyticsService->getWeakAreas($studentId),
                'strong' => $this->analyticsService->getStrongAreas($studentId),
            ],
        ]);
    }

    /**
     * Get study streak.
     */
    public function streak(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $this->analyticsService->getStudyStreak(auth()->id()),
        ]);
    }

    /**
     * Get weekly activity.
     */
    public function weeklyActivity(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $this->analyticsService->getWeeklyActivity(auth()->id()),
        ]);
    }

    /**
     * Get improvement trend.
     */
    public function improvementTrend(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $this->analyticsService->getImprovementTrend(auth()->id()),
        ]);
    }

    /**
     * Get analytics for a specific student (admin/teacher).
     */
    public function forStudent(int $studentId): JsonResponse
    {
        $analytics = $this->analyticsService->getStudentAnalytics($studentId);

        return response()->json([
            'success' => true,
            'data' => $analytics,
        ]);
    }
}
