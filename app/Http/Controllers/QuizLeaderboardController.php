<?php

namespace App\Http\Controllers;

use App\Models\QuizLeaderboard;
use App\Models\UserDailyAnalytics;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

/**
 * Quiz Leaderboard Controller
 * 
 * Leaderboard for single "Quiz" category only.
 * Other exam categories (Grade 6, 8, 12, COC, etc.) are NOT tracked here.
 * Only premium users appear on leaderboards.
 */
class QuizLeaderboardController extends Controller
{
    /**
     * Get quiz leaderboard
     */
    public function index(): JsonResponse
    {
        $user = Auth::user();
        
        // Check premium status
        if (!$user->isPremium()) {
            return response()->json([
                'success' => false,
                'message' => 'Premium subscription required',
                'error' => 'Leaderboard access is premium-only.',
            ], 403);
        }

        $leaderboard = QuizLeaderboard::with('user')
            ->orderBy('rank', 'asc')
            ->take(100)
            ->get()
            ->map(function ($entry) use ($user) {
                return [
                    'rank' => $entry->rank,
                    'user_id' => $entry->user_id,
                    'name' => $entry->user->name,
                    'is_current_user' => $entry->user_id === $user->id,
                    'total_points' => $entry->total_points,
                    'quizzes_attempted' => $entry->quizzes_attempted,
                    'accuracy_rate' => $entry->getFormattedAccuracy(),
                ];
            });

        // Get current user's rank
        $userRank = QuizLeaderboard::where('user_id', $user->id)->first();

        return response()->json([
            'success' => true,
            'data' => [
                'leaderboard' => $leaderboard,
                'user_rank' => $userRank ? [
                    'rank' => $userRank->rank,
                    'total_points' => $userRank->total_points,
                    'quizzes_attempted' => $userRank->quizzes_attempted,
                ] : null,
            ]
        ]);
    }

    /**
     * Get user details from leaderboard
     * Shows detailed analytics when clicking on a user
     */
    public function getUserDetails(int $userId): JsonResponse
    {
        $currentUser = Auth::user();
        
        if (!$currentUser->isPremium()) {
            return response()->json([
                'success' => false,
                'message' => 'Premium subscription required',
            ], 403);
        }

        $user = User::find($userId);
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found',
            ], 404);
        }

        // Daily breakdown (last 30 days)
        $dailyBreakdown = UserDailyAnalytics::getDailyBreakdown($userId, 30);

        // Overall stats
        $overallStats = UserDailyAnalytics::getOverallStats($userId);

        // Current period stats
        $today = today();
        $weekStart = $today->copy()->startOfWeek();
        $monthStart = $today->copy()->startOfMonth();

        $dailyStats = QuizLeaderboard::where('user_id', $userId)
            ->where('period_type', 'daily')
            ->whereDate('period_start', $today)
            ->first();

        $weeklyStats = QuizLeaderboard::where('user_id', $userId)
            ->where('period_type', 'weekly')
            ->whereDate('period_start', $weekStart)
            ->first();

        $monthlyStats = QuizLeaderboard::where('user_id', $userId)
            ->where('period_type', 'monthly')
            ->whereDate('period_start', $monthStart)
            ->first();

        return response()->json([
            'success' => true,
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                ],
                'daily_breakdown' => $dailyBreakdown,
                'overall_stats' => $overallStats,
                'current_period' => [
                    'daily' => $dailyStats ? [
                        'points' => $dailyStats->total_points,
                        'correct' => $dailyStats->correct_answers,
                        'incorrect' => $dailyStats->incorrect_answers,
                        'quizzes' => $dailyStats->quizzes_attempted,
                        'rank' => $dailyStats->rank,
                    ] : null,
                    'weekly' => $weeklyStats ? [
                        'points' => $weeklyStats->total_points,
                        'correct' => $weeklyStats->correct_answers,
                        'incorrect' => $weeklyStats->incorrect_answers,
                        'quizzes' => $weeklyStats->quizzes_attempted,
                        'rank' => $weeklyStats->rank,
                    ] : null,
                    'monthly' => $monthlyStats ? [
                        'points' => $monthlyStats->total_points,
                        'correct' => $monthlyStats->correct_answers,
                        'incorrect' => $monthlyStats->incorrect_answers,
                        'quizzes' => $monthlyStats->quizzes_attempted,
                        'rank' => $monthlyStats->rank,
                    ] : null,
                ],
            ]
        ]);
    }

    /**
     * Get combined leaderboard (all periods summary)
     */
    public function getSummary(): JsonResponse
    {
        $user = Auth::user();
        
        if (!$user->isPremium()) {
            return response()->json([
                'success' => false,
                'message' => 'Premium subscription required',
            ], 403);
        }

        $today = today();

        return response()->json([
            'success' => true,
            'data' => [
                'daily' => [
                    'date' => $today->toDateString(),
                    'url' => '/api/quiz/leaderboard/daily',
                ],
                'weekly' => [
                    'week_start' => $today->startOfWeek()->toDateString(),
                    'week_end' => $today->endOfWeek()->toDateString(),
                    'url' => '/api/quiz/leaderboard/weekly',
                ],
                'monthly' => [
                    'month_start' => $today->startOfMonth()->toDateString(),
                    'month_end' => $today->endOfMonth()->toDateString(),
                    'url' => '/api/quiz/leaderboard/monthly',
                ],
            ]
        ]);
    }
}
