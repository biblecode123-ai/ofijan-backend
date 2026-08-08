<?php

namespace App\Http\Controllers\Api\V1\Leaderboard;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\QuizLeaderboard;
use App\Models\User;
use App\Models\UserDailyAnalytics;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizLeaderboardController extends BaseController
{
    /**
     * GET /quiz/leaderboard?period=daily|weekly|monthly
     *
     * Returns the leaderboard for ONE period, scoped to the current window
     * (period_start <= now <= period_end). Previously every period was mixed
     * together and ranked globally — daily/weekly/monthly rows all ranked as
     * one board. The requester's rank is computed inside the same window.
     */
    public function index(Request $request): JsonResponse
    {
        $user = Auth::user();

        if (!$user->isPremium()) {
            return $this->forbiddenResponse('Leaderboard access is premium-only.');
        }

        $period = $request->query('period', 'daily');
        if (!in_array($period, ['daily', 'weekly', 'monthly'], true)) {
            $period = 'daily';
        }

        $query = QuizLeaderboard::with('user')
            ->where('period_type', $period)
            ->whereDate('period_start', '<=', now())
            ->whereDate('period_end', '>=', now());

        $leaderboard = (clone $query)->orderBy('rank', 'asc')->paginate(10);

        $leaderboard->getCollection()->transform(function ($entry) use ($user) {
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

        $userRank = (clone $query)->where('user_id', $user->id)->first();

        return $this->successResponse([
            'period' => $period,
            'leaderboard' => $leaderboard,
            'user_rank' => $userRank ? [
                'rank' => $userRank->rank,
                'total_points' => $userRank->total_points,
                'quizzes_attempted' => $userRank->quizzes_attempted,
            ] : null,
        ]);
    }

    public function getUserDetails(int $userId): JsonResponse
    {
        $currentUser = Auth::user();

        if (!$currentUser->isPremium()) {
            return $this->forbiddenResponse('Premium subscription required');
        }

        $user = User::find($userId);

        if (!$user) {
            return $this->notFoundResponse('User not found');
        }

        $dailyBreakdown = UserDailyAnalytics::getDailyBreakdown($userId, 30);
        $overallStats = UserDailyAnalytics::getOverallStats($userId);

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

        return $this->successResponse([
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
        ]);
    }

    public function getSummary(): JsonResponse
    {
        $user = Auth::user();

        if (!$user->isPremium()) {
            return $this->forbiddenResponse('Premium subscription required');
        }

        $today = today();

        // The index endpoint accepts ?period= — these URLs are the live ones.
        return $this->successResponse([
            'daily' => [
                'date' => $today->toDateString(),
                'url' => '/api/v1/quiz/leaderboard?period=daily',
            ],
            'weekly' => [
                'week_start' => $today->startOfWeek()->toDateString(),
                'week_end' => $today->endOfWeek()->toDateString(),
                'url' => '/api/v1/quiz/leaderboard?period=weekly',
            ],
            'monthly' => [
                'month_start' => $today->startOfMonth()->toDateString(),
                'month_end' => $today->endOfMonth()->toDateString(),
                'url' => '/api/v1/quiz/leaderboard?period=monthly',
            ],
        ]);
    }
}
