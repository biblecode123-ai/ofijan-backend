<?php

namespace App\Http\Controllers\Api\V1\Quiz;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\League;
use App\Models\LeagueMembership;
use App\Models\StandaloneQuizAnswer;
use App\Models\StandaloneQuizAttempt;
use App\Models\Streak;
use App\Models\StreakMilestone;
use App\Services\Quiz\QuizRules;
use App\Services\Quiz\QuizService;
use Illuminate\Http\Request;

/**
 * Student-facing quiz gamification: XP, ranks and the daily streak.
 *
 * The quizzes themselves are standalone quizzes (StudentStandaloneQuizController);
 * this controller only reads the shared XP ledger and streak they feed.
 */
class QuizController extends BaseController
{
    public function __construct(private QuizService $quiz)
    {
    }

    public function myStreak(Request $request)
    {
        $streak = Streak::firstOrCreate(['user_id' => $request->user()->id]);

        // Smallest active milestone above the current streak — the next goal
        // the student can hit. Null when every milestone is already earned.
        $nextMilestone = StreakMilestone::where('is_active', true)
            ->where('required_days', '>', $streak->effectiveCurrent())
            ->orderBy('required_days')
            ->first();

        return response()->json([
            'success' => true,
            'data' => [
                // A streak whose gap is too long for the student's freezes
                // is already broken; show 0 instead of the stale number.
                'current_streak' => $streak->effectiveCurrent(),
                'longest_streak' => (int) $streak->longest_streak,
                'last_active_date' => $streak->last_active_date ? $streak->last_active_date->toDateString() : null,
                'is_at_risk' => $streak->isAtRisk(),
                'played_today' => $streak->last_active_date !== null && $streak->last_active_date->isToday(),
                'freezes_available' => QuizService::supportsStreakFreezes() ? (int) $streak->freezes_available : 0,
                'freezes_max' => QuizRules::int('quiz_streak_freeze_max'),
                'next_milestone' => $nextMilestone ? [
                    'day' => (int) $nextMilestone->required_days,
                    'bonus_xp' => (int) $nextMilestone->reward_xp,
                    'bonus_freezes' => (int) ($nextMilestone->reward_freezes ?? 0),
                    'name' => $nextMilestone->name,
                ] : null,
            ],
        ]);
    }

    public function xpHistory(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => $this->quiz->xpHistory($request->user()->id, (int) $request->get('limit', 50)),
        ]);
    }

    public function myXpRank(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => [
                'total_xp' => $this->quiz->totalXp($request->user()->id),
                'rank_all_time' => $this->quiz->generalRank($request->user()->id, 'all_time'),
                'rank_daily' => $this->quiz->generalRank($request->user()->id, 'daily'),
            ],
        ]);
    }

    /**
     * One-call gamification aggregate for the student quiz header: XP, ranks,
     * streak, active league membership and quiz-scoped performance stats.
     * Replaces the page's old multi-call phantom contract
     * (quizEngineApi.me() + stats()) with a single authoritative payload.
     */
    public function myProfile(Request $request)
    {
        $userId = $request->user()->id;

        $streak = Streak::firstOrCreate(['user_id' => $userId]);

        $membership = LeagueMembership::with('league')
            ->where('user_id', $userId)
            ->where('is_active', true)
            ->whereHas('league', fn ($q) => $q->where('is_active', true))
            ->orderByDesc('total_xp_earned')
            ->first();

        // Next league tier above the student's lifetime XP.
        $totalXp = $this->quiz->totalXp($userId);
        $nextLeague = League::where('is_active', true)
            ->where('min_xp', '>', $totalXp)
            ->orderBy('tier_order')
            ->orderBy('min_xp')
            ->first();

        // Quiz stats from the student's finished standalone quizzes.
        $quizStats = null;
        try {
            $attemptIds = StandaloneQuizAttempt::where('user_id', $userId)
                ->where('status', 'completed')
                ->limit(500)
                ->pluck('id');
            $answered = StandaloneQuizAnswer::whereIn('attempt_id', $attemptIds)->count();
            $correct = (int) StandaloneQuizAnswer::whereIn('attempt_id', $attemptIds)->where('is_correct', true)->count();
            $quizStats = [
                'quizzes_completed' => (int) StandaloneQuizAttempt::where('user_id', $userId)->where('status', 'completed')->count(),
                'questions_answered' => (int) $answered,
                'correct_answers' => $correct,
                'overall_accuracy' => $answered > 0 ? round(($correct / $answered) * 100, 1) : 0,
            ];
        } catch (\Throwable) {
            $quizStats = null; // additive — never block the page
        }

        return response()->json([
            'success' => true,
            'data' => [
                'lifetime_xp' => $totalXp,
                'xp_earned_today' => (int) \App\Models\XpAward::where('user_id', $userId)
                    ->whereBetween('created_at', [now()->startOfDay(), now()->endOfDay()])
                    ->sum('xp_amount'),
                'rank_all_time' => $this->quiz->generalRank($userId, 'all_time'),
                'rank_daily' => $this->quiz->generalRank($userId, 'daily'),
                'streak' => [
                    'current_streak' => $streak->effectiveCurrent(),
                    'longest_streak' => (int) $streak->longest_streak,
                    'is_at_risk' => $streak->isAtRisk(),
                    'freezes_available' => QuizService::supportsStreakFreezes() ? (int) $streak->freezes_available : 0,
                ],
                'my_league' => $membership?->league ? [
                    'id' => $membership->league->id,
                    'name' => $membership->league->name,
                ] : null,
                'next_league' => $nextLeague ? [
                    'id' => $nextLeague->id,
                    'name' => $nextLeague->name,
                    'min_xp' => (int) $nextLeague->min_xp,
                ] : null,
                'xp_to_next_league' => $nextLeague ? max(0, (int) $nextLeague->min_xp - $totalXp) : null,
                'stats' => $quizStats,
            ],
        ]);
    }

    /**
     * Overall XP board (all students, every quiz) for a period. Other
     * students show by their short public name; the viewer sees their own
     * full name, an is_current_user flag, and `me` with their own standing
     * even when they are below the rows returned.
     */
    public function xpLeaderboard(Request $request)
    {
        $period = $request->query('period', 'all_time');

        if (! in_array($period, QuizService::GENERAL_PERIODS, true)) {
            return response()->json(['success' => false, 'message' => 'Invalid period.'], 422);
        }

        $viewer = $request->user();
        $board = $this->quiz->generalLeaderboardPage(
            $period,
            (int) $request->query('page', 1),
            (int) ($request->query('per_page') ?? $request->query('limit', 50)),
        );
        $ranked = $board['rows'];

        $userIds = collect($ranked)->pluck('user_id')->unique()->values();
        $names = \App\Models\User::whereIn('id', $userIds)->pluck('name', 'id');
        foreach ($ranked as &$entry) {
            $isMe = $viewer && (int) $entry['user_id'] === (int) $viewer->id;
            $entry['is_current_user'] = $isMe;
            $entry['name'] = $isMe ? ($viewer->name ?: 'You') : QuizRules::publicName($names->get($entry['user_id']));
        }
        unset($entry);

        $me = $viewer ? $this->quiz->generalStanding($viewer->id, $period) : null;

        return response()->json([
            'success' => true,
            'data' => $ranked,
            'me' => $me ? $me + ['user_id' => $viewer->id, 'name' => $viewer->name] : null,
            'players' => $me['players'] ?? $board['total'],
            'period' => $period,
            'meta' => [
                'current_page' => $board['page'],
                'per_page' => $board['per_page'],
                'total' => $board['total'],
                'last_page' => $board['last_page'],
            ],
        ]);
    }
}
