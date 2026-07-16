<?php

namespace App\Http\Controllers\Api\V1\Exam;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\SystemAnalytics;
use App\Models\Exam;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

/**
 * Quiz Analytics Controller
 * 
 * System-wide analytics tracking:
 * - Daily participants
 * - Total quiz attempts
 * - Average scores
 * - Completion rates
 */
class QuizAnalyticsController extends BaseController
{
    /**
     * Get today's analytics summary
     */
    public function getToday(): JsonResponse
    {
        $user = Auth::user();
        
        // Only admins can view system analytics
        if (!$user->hasRole('admin')) {
            return response()->json([
                'success' => false,
                'message' => 'Admin access required',
            ], 403);
        }

        $analytics = SystemAnalytics::getTodaySummary();
        
        // Get additional stats
        $totalQuizzes = Exam::where('is_premium', true)->count();
        $activeUsers = User::where('is_active', true)->where('is_premium', true)->count();
        
        return response()->json([
            'success' => true,
            'data' => [
                'date' => today()->toDateString(),
                'total_participants' => $analytics['total_participants'],
                'total_attempts' => $analytics['total_attempts'],
                'completed_attempts' => $analytics['completed_attempts'],
                'average_score' => $analytics['average_score'],
                'average_accuracy' => $analytics['average_accuracy'],
                'completion_rate' => $analytics['completion_rate'],
                'total_quizzes_available' => $totalQuizzes,
                'active_premium_users' => $activeUsers,
            ]
        ]);
    }

    /**
     * Get analytics for date range
     */
    public function getRange(string $startDate, string $endDate): JsonResponse
    {
        $user = Auth::user();
        
        if (!$user->hasRole('admin')) {
            return response()->json([
                'success' => false,
                'message' => 'Admin access required',
            ], 403);
        }

        // Validate dates
        try {
            $start = Carbon::parse($startDate);
            $end = Carbon::parse($endDate);
            
            if ($end->isBefore($start)) {
                return response()->json([
                    'success' => false,
                    'message' => 'End date must be after start date',
                ], 400);
            }
            
            if ($start->diffInDays($end) > 90) {
                return response()->json([
                    'success' => false,
                    'message' => 'Date range cannot exceed 90 days',
                ], 400);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid date format',
            ], 400);
        }

        $summary = SystemAnalytics::getRangeSummary($startDate, $endDate);
        
        // Daily breakdown
        $dailyStats = SystemAnalytics::betweenDates($startDate, $endDate)
            ->orderBy('date', 'asc')
            ->get()
            ->map(function ($record) {
                $completionRate = $record->total_attempts > 0 
                    ? ($record->completed_attempts / $record->total_attempts) * 100 
                    : 0;
                
                return [
                    'date' => $record->date->toDateString(),
                    'participants' => $record->total_participants,
                    'attempts' => $record->total_attempts,
                    'completed' => $record->completed_attempts,
                    'average_score' => number_format((float) $record->average_score, 1),
                    'completion_rate' => number_format((float) $completionRate, 1) . '%',
                ];
            });

        return response()->json([
            'success' => true,
            'data' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
                'summary' => $summary,
                'daily_breakdown' => $dailyStats,
            ]
        ]);
    }

    /**
     * Get last 7 days analytics
     */
    public function getLast7Days(): JsonResponse
    {
        $user = Auth::user();
        
        if (!$user->hasRole('admin')) {
            return response()->json([
                'success' => false,
                'message' => 'Admin access required',
            ], 403);
        }

        $endDate = today()->toDateString();
        $startDate = today()->subDays(6)->toDateString();

        return $this->getRange($startDate, $endDate)->getData(true);
    }

    /**
     * Get last 30 days analytics
     */
    public function getLast30Days(): JsonResponse
    {
        $user = Auth::user();
        
        if (!$user->hasRole('admin')) {
            return response()->json([
                'success' => false,
                'message' => 'Admin access required',
            ], 403);
        }

        $endDate = today()->toDateString();
        $startDate = today()->subDays(29)->toDateString();

        return $this->getRange($startDate, $endDate)->getData(true);
    }

    /**
     * Get dashboard summary (for admin dashboard)
     */
    public function getDashboard(): JsonResponse
    {
        $user = Auth::user();
        
        if (!$user->hasRole('admin')) {
            return response()->json([
                'success' => false,
                'message' => 'Admin access required',
            ], 403);
        }

        $today = SystemAnalytics::getTodaySummary();
        
        // Yesterday comparison
        $yesterday = SystemAnalytics::forDate(today()->subDay()->toDateString())->first();
        
        // This week vs last week
        $thisWeekStart = today()->startOfWeek()->toDateString();
        $thisWeekEnd = today()->toDateString();
        $lastWeekStart = today()->subWeek()->startOfWeek()->toDateString();
        $lastWeekEnd = today()->subWeek()->endOfWeek()->toDateString();
        
        $thisWeek = SystemAnalytics::getRangeSummary($thisWeekStart, $thisWeekEnd);
        $lastWeek = SystemAnalytics::getRangeSummary($lastWeekStart, $lastWeekEnd);
        
        return response()->json([
            'success' => true,
            'data' => [
                'today' => $today,
                'yesterday' => $yesterday ? [
                    'participants' => $yesterday->total_participants,
                    'attempts' => $yesterday->total_attempts,
                    'average_score' => number_format((float) $yesterday->average_score, 1),
                ] : null,
                'this_week' => $thisWeek,
                'last_week' => $lastWeek,
                'trends' => [
                    'participants_change' => $this->calculateChange($today['total_participants'], $yesterday->total_participants ?? 0),
                    'attempts_change' => $this->calculateChange($today['total_attempts'], $yesterday->total_attempts ?? 0),
                    'weekly_participants_change' => $this->calculateChange($thisWeek['total_participants'], $lastWeek['total_participants']),
                ],
            ]
        ]);
    }

    /**
     * Calculate percentage change
     */
    private function calculateChange($current, $previous): array
    {
        if ($previous == 0) {
            return [
                'value' => $current > 0 ? '+100%' : '0%',
                'percentage' => $current > 0 ? 100 : 0,
                'direction' => $current > 0 ? 'up' : 'same',
            ];
        }

        $change = (($current - $previous) / $previous) * 100;
        $direction = $change > 0 ? 'up' : ($change < 0 ? 'down' : 'same');

        return [
            'value' => ($change > 0 ? '+' : '') . number_format($change, 1) . '%',
            'percentage' => abs($change),
            'direction' => $direction,
        ];
    }
}
