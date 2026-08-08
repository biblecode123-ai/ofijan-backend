<?php

namespace App\Http\Controllers\Api\V1\QuizEngine;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\QuizEngine\League;
use App\Models\QuizEngine\LeagueLeaderboard;
use App\Models\QuizEngine\Streak;
use App\Models\QuizEngine\XpAward;
use App\Services\PointService;
use App\Services\QuizEngine\Exceptions\QuizEngineException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/**
 * Student-facing gamification read endpoints: league tiers + progression,
 * the per-league XP leaderboard (with server-side rank deltas), and the
 * student's gamification profile (XP, league, streak + next milestone).
 *
 * All routes live in the auth:sanctum quiz-engine group.
 */
class GamificationController extends BaseController
{
    use HandlesQuizErrors;

    // ------------------------------------------------------------------
    // GET /quiz-engine/leagues
    // ------------------------------------------------------------------

    /**
     * Lists league tiers and the requester's progression. my_league is the
     * highest active tier whose min_xp their lifetime XP satisfies (null when
     * no active leagues exist); next_league is the next higher tier and
     * xp_to_next_league is max(0, next.min_xp − lifetime_xp), null at the
     * top tier.
     */
    public function leagues(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            $leagues = League::where('is_active', true)->orderBy('tier_order')->get();
            $lifetimeXp = (int) XpAward::where('user_id', $user->id)->sum('total_xp');

            $myLeague = League::forStudent($user);
            $nextLeague = null;
            $xpToNext = null;
            if ($myLeague) {
                // Next higher tier — filter (not tier_order + 1) so gaps in
                // tier_order never skip a league.
                $nextLeague = $leagues->where('tier_order', '>', $myLeague->tier_order)
                    ->sortBy('tier_order')
                    ->first();
                $xpToNext = $nextLeague ? max(0, $nextLeague->min_xp - $lifetimeXp) : null;
            } elseif ($leagues->isNotEmpty()) {
                // Below every threshold: point new students at the first tier.
                $nextLeague = $leagues->sortBy('tier_order')->first();
                $xpToNext = max(0, $nextLeague->min_xp - $lifetimeXp);
            }

            return $this->successResponse([
                'leagues' => $leagues->map(fn (League $league) => $this->leagueArray($league))->values(),
                'lifetime_xp' => $lifetimeXp,
                'my_league' => $this->leagueArray($myLeague),
                'next_league' => $this->leagueArray($nextLeague),
                'xp_to_next_league' => $xpToNext,
            ], 'Leagues');
        } catch (\Throwable $e) {
            return $this->engineErrorResponse($e);
        }
    }

    // ------------------------------------------------------------------
    // GET /quiz-engine/leaderboard
    // ------------------------------------------------------------------

    /**
     * Per-league, per-period ranked XP board read from league_leaderboards
     * (rebuilt by the quiz-engine:leaderboards command). The `me` block
     * carries a server-computed rank_delta = previous − current rank
     * (positive = climbed). all_time has no previous window → rank_delta null.
     * An empty board (command never run / no rows in the window) returns an
     * empty row list with me.rank null — the frontend renders "No scores yet".
     */
    public function leaderboard(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'league_id' => 'nullable|exists:leagues,id',
                'period' => 'nullable|in:daily,weekly,monthly,all_time',
                'page' => 'nullable|integer|min:1',
                'per_page' => 'nullable|integer|min:1|max:50',
            ]);

            $user = $request->user();
            $period = $validated['period'] ?? LeagueLeaderboard::PERIOD_ALL_TIME;

            $leagueId = $validated['league_id'] ?? null;
            if (!$leagueId) {
                $leagueId = League::forStudent($user)?->id;
            }
            if (!$leagueId) {
                throw new QuizEngineException('LEAGUE_NOT_FOUND', 422);
            }

            [$start, $end] = $this->periodWindow($period);
            $previousStart = $this->previousPeriodStart($period);

            // Current window rows, ranked by total_xp (ties by quizzes_completed).
            $rows = LeagueLeaderboard::with('user')
                ->where('league_id', $leagueId)
                ->where('period_type', $period)
                ->whereDate('period_start', $start->toDateString())
                ->orderByDesc('total_xp')
                ->orderByDesc('quizzes_completed')
                ->get();

            $ranked = $rows->values()->map(function ($row, $index) use ($user) {
                return [
                    'rank' => $index + 1,
                    'user_id' => (int) $row->user_id,
                    'name' => $row->user?->name,
                    'avatar' => $row->user?->avatar,
                    'league_id' => (int) $row->league_id,
                    'total_xp' => (int) $row->total_xp,
                    'quizzes_completed' => (int) $row->quizzes_completed,
                    'is_current_user' => (int) $row->user_id === (int) $user->id,
                ];
            });

            $page = max(1, (int) ($validated['page'] ?? 1));
            $perPage = min(50, max(1, (int) ($validated['per_page'] ?? 20)));
            $total = $ranked->count();
            $paged = $ranked->forPage($page, $perPage)->values();

            // Current + previous-window rank for the requester.
            $meRow = $rows->firstWhere('user_id', $user->id);
            $meRank = $meRow ? $this->positionOf($rows, $user->id) : null;

            $previousRank = null;
            if ($previousStart !== null) {
                $previousRows = LeagueLeaderboard::with('user')
                    ->where('league_id', $leagueId)
                    ->where('period_type', $period)
                    ->whereDate('period_start', $previousStart)
                    ->orderByDesc('total_xp')
                    ->orderByDesc('quizzes_completed')
                    ->get();
                // Absent from the previous window → no rank to compare against;
                // positionOf returning 0 would fake a bottom-ranked delta.
                $previousRow = $previousRows->firstWhere('user_id', $user->id);
                $previousRank = $previousRow
                    ? $this->positionOf($previousRows, $user->id)
                    : null;
            }

            // rank_delta = previous − current; positive means climbed.
            $rankDelta = ($meRank !== null && $previousRank !== null)
                ? $previousRank - $meRank
                : null;

            return $this->successResponse([
                'league_id' => (int) $leagueId,
                'period' => $period,
                'period_start' => $start->toDateString(),
                'period_end' => $end->toDateString(),
                'leaderboard' => [
                    'current_page' => $page,
                    'per_page' => $perPage,
                    'total' => $total,
                    'total_pages' => (int) ceil($total / $perPage),
                    'data' => $paged,
                ],
                'me' => [
                    'user_id' => (int) $user->id,
                    'rank' => $meRank,
                    'total_xp' => (int) ($meRow->total_xp ?? 0),
                    'rank_delta' => $rankDelta,
                    'is_current_user' => true,
                ],
            ], 'Leaderboard');
        } catch (ValidationException $e) {
            return $this->validationErrorResponse($e->errors());
        } catch (\Throwable $e) {
            return $this->engineErrorResponse($e);
        }
    }

    // ------------------------------------------------------------------
    // GET /quiz-engine/me
    // ------------------------------------------------------------------

    /**
     * The student's gamification profile: lifetime + today XP, current/next
     * league, and streak chips with at-risk + next-milestone logic.
     */
    public function me(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            $points = app(PointService::class);

            $lifetimeXp = (int) XpAward::where('user_id', $user->id)->sum('total_xp');
            $xpToday = (int) XpAward::where('user_id', $user->id)
                ->where('awarded_at', '>=', now()->startOfDay())
                ->sum('total_xp');

            $myLeague = League::forStudent($user);
            $nextLeague = null;
            $xpToNext = null;
            if ($myLeague) {
                $nextLeague = League::where('is_active', true)
                    ->where('tier_order', '>', $myLeague->tier_order)
                    ->orderBy('tier_order')
                    ->first();
                $xpToNext = $nextLeague ? max(0, $nextLeague->min_xp - $lifetimeXp) : null;
            } else {
                // Below every threshold: first tier is the next milestone.
                $nextLeague = League::where('is_active', true)->orderBy('tier_order')->first();
                $xpToNext = $nextLeague ? max(0, $nextLeague->min_xp - $lifetimeXp) : null;
            }

            $streak = Streak::where('user_id', $user->id)->first();

            return $this->successResponse([
                'lifetime_xp' => $lifetimeXp,
                'xp_earned_today' => $xpToday,
                'my_league' => $this->leagueArray($myLeague),
                'next_league' => $this->leagueArray($nextLeague),
                'xp_to_next_league' => $xpToNext,
                'streak' => $this->streakArray($streak, $points),
            ], 'My gamification profile');
        } catch (\Throwable $e) {
            return $this->engineErrorResponse($e);
        }
    }

    // ------------------------------------------------------------------
    // Helpers
    // ------------------------------------------------------------------

    private function leagueArray(?League $league): ?array
    {
        if (!$league) {
            return null;
        }

        return [
            'id' => $league->id,
            'name' => $league->name,
            'slug' => $league->slug,
            'tier_order' => $league->tier_order,
            'min_xp' => $league->min_xp,
            'icon' => $league->icon,
        ];
    }

    /**
     * Streak chips for /me. is_at_risk is true only when the streak was
     * active yesterday but not yet today (play today to keep it); an older
     * last_active_date means the streak is already broken, not merely at risk.
     * next_milestone is the next configured milestone day above the current
     * streak, or null past the final milestone.
     */
    private function streakArray(?Streak $streak, PointService $points): array
    {
        $current = $streak ? (int) $streak->current_streak : 0;
        $longest = $streak ? (int) $streak->longest_streak : 0;
        $lastActive = $streak?->last_active_date?->toDateString();

        $yesterday = today()->subDay()->toDateString();

        return [
            'current_streak' => $current,
            'longest_streak' => $longest,
            'last_active_date' => $lastActive,
            'is_at_risk' => $current > 0 && $lastActive === $yesterday,
            'next_milestone' => $this->nextMilestone($current, $points),
        ];
    }

    private function nextMilestone(int $currentStreak, PointService $points): ?array
    {
        // Dynamic: any configured xp_streak_day_N milestone (not just 3/7/30).
        foreach ($points->getStreakMilestones() as $day => $bonus) {
            if ($currentStreak < $day) {
                return ['day' => $day, 'bonus_xp' => $bonus];
            }
        }

        return null;
    }

    /**
     * 1-based position of a user in an already-ordered row collection.
     */
    private function positionOf($rows, int $userId): int
    {
        $index = $rows->search(fn ($row) => (int) $row->user_id === $userId);

        return $index === false ? 0 : $index + 1;
    }

    /**
     * [start, end] window for a period. Mirrors RebuildQuizEngineLeaderboards
     * so the endpoint reads exactly the rows the command writes.
     */
    private function periodWindow(string $period): array
    {
        return match ($period) {
            LeagueLeaderboard::PERIOD_DAILY => [now()->startOfDay(), now()->endOfDay()],
            LeagueLeaderboard::PERIOD_WEEKLY => [now()->startOfWeek(), now()->endOfWeek()],
            LeagueLeaderboard::PERIOD_MONTHLY => [now()->startOfMonth(), now()->endOfMonth()],
            default => [now()->subYears(10), now()],
        };
    }

    /**
     * The period_start date of the previous window (for rank deltas), or null
     * for periods without a previous window (all_time).
     */
    private function previousPeriodStart(string $period): ?string
    {
        return match ($period) {
            LeagueLeaderboard::PERIOD_DAILY => now()->subDay()->startOfDay()->toDateString(),
            LeagueLeaderboard::PERIOD_WEEKLY => now()->subWeek()->startOfWeek()->toDateString(),
            LeagueLeaderboard::PERIOD_MONTHLY => now()->subMonth()->startOfMonth()->toDateString(),
            default => null,
        };
    }
}
