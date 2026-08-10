<?php

namespace App\Http\Controllers\Api\V1\QuizEngine;

use App\Http\Controllers\Api\V1\BaseController;
use App\Models\QuizEngine\Answer;
use App\Models\QuizEngine\League;
use App\Models\QuizEngine\LeagueLeaderboard;
use App\Models\QuizEngine\LeagueMembership;
use App\Models\QuizEngine\Streak;
use App\Models\QuizEngine\XpAward;
use App\Models\User;
use App\Services\PointService;
use App\Services\QuizEngine\Exceptions\QuizEngineException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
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
            $myMemberships = LeagueMembership::where('student_id', $user->id)
                ->pluck('league_id')
                ->map(fn ($id) => (int) $id)
                ->values()
                ->all();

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
                'my_memberships' => $myMemberships,
            ], 'Leagues');
        } catch (\Throwable $e) {
            return $this->engineErrorResponse($e);
        }
    }

    /**
     * Enroll the student in a league (POST /quiz-engine/leagues/{league}/join).
     * Idempotent — joining an already-joined league is a no-op. Once joined,
     * the student's XP and speed count toward that league's boards.
     */
    public function join(Request $request, League $league): JsonResponse
    {
        try {
            if (!$league->is_active) {
                throw new QuizEngineException('LEAGUE_NOT_FOUND', 422);
            }
            LeagueMembership::firstOrCreate(
                ['student_id' => $request->user()->id, 'league_id' => $league->id],
                ['joined_at' => now()]
            );
            return $this->successResponse([
                'league_id' => (int) $league->id,
                'joined' => true,
            ], 'Joined league');
        } catch (\Throwable $e) {
            return $this->engineErrorResponse($e);
        }
    }

    /**
     * Unenroll from a league (DELETE /quiz-engine/leagues/{league}/leave).
     * Idempotent — leaving a league you are not in is a no-op.
     */
    public function leave(Request $request, League $league): JsonResponse
    {
        try {
            LeagueMembership::where('student_id', $request->user()->id)
                ->where('league_id', $league->id)
                ->delete();
            return $this->successResponse([
                'league_id' => (int) $league->id,
                'joined' => false,
            ], 'Left league');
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
                'period' => 'nullable|in:daily,weekly,monthly,yearly,all_time',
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

    /**
     * Fastest-correct-answers board (GET /quiz-engine/leaderboard/speed).
     *
     * Ranks students in a league by their MEAN response time per CORRECT
     * answer within the period window. Per-question response time is derived
     * server-side from quiz_engine_answers.answered_at: the gap between
     * consecutive answers in the same attempt (an attempt's first in-window
     * answer is measured from attempts.started_at). The delta chain spans
     * every answer — correct or not — so a gap that contains a wrong answer
     * is split accurately; only the gaps ending at a CORRECT answer count.
     * Correctness is the gate, speed is the metric — tracked separately.
     * Rows sort ascending (lower average = faster); ties break by more
     * correct answers first.
     */
    public function speedLeaderboard(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'league_id' => 'nullable|exists:leagues,id',
                'period' => 'nullable|in:daily,weekly,monthly,yearly,all_time',
                'min_correct' => 'nullable|integer|min:1|max:50',
                'page' => 'nullable|integer|min:1',
                'per_page' => 'nullable|integer|min:1|max:50',
            ]);

            $user = $request->user();
            $period = $validated['period'] ?? LeagueLeaderboard::PERIOD_ALL_TIME;
            $minCorrect = (int) ($validated['min_correct'] ?? 1);

            $leagueId = $validated['league_id'] ?? null;
            if (!$leagueId) {
                $leagueId = League::forStudent($user)?->id;
            }
            if (!$leagueId) {
                throw new QuizEngineException('LEAGUE_NOT_FOUND', 422);
            }

            $league = League::find($leagueId);
            // Students compete on a league's board when they are EXPLICIT
            // members, or (legacy) when they have no memberships anywhere and
            // their lifetime-XP bracket is this league.
            $members = LeagueMembership::where('league_id', $leagueId)
                ->pluck('student_id')
                ->map(fn ($id) => (int) $id)
                ->values();
            $memberedUserIds = LeagueMembership::query()
                ->pluck('student_id')
                ->unique()
                ->map(fn ($id) => (int) $id)
                ->values()
                ->all();
            $nextLeague = League::query()
                ->where('is_active', true)
                ->where('min_xp', '>', $league->min_xp)
                ->orderBy('min_xp')
                ->first();
            $lifetimeByUser = XpAward::query()
                ->selectRaw('user_id, SUM(total_xp) as lifetime')
                ->groupBy('user_id')
                ->pluck('lifetime', 'user_id');
            $bracketOnly = collect($lifetimeByUser)
                ->filter(fn ($xp, $uid) => !in_array((int) $uid, $memberedUserIds, true)
                    && $xp >= $league->min_xp && ($nextLeague === null || $xp < $nextLeague->min_xp))
                ->keys()
                ->map(fn ($id) => (int) $id)
                ->values();
            $qualifying = $members->merge($bracketOnly)->unique()->values()->all();

            [$start, $end] = $this->periodWindow($period);

            $rows = $this->speedStats($qualifying, $start, $end, $minCorrect);

            // Rank + annotate with user identity.
            $userIds = array_column($rows, 'user_id');
            $users = User::query()->whereIn('id', $userIds)->get()->keyBy('id');
            $ranked = [];
            foreach ($rows as $index => $row) {
                $profile = $users->get($row['user_id']);
                $ranked[] = [
                    'rank' => $index + 1,
                    'user_id' => $row['user_id'],
                    'name' => $profile?->name,
                    'avatar' => $profile?->avatar,
                    'league_id' => (int) $leagueId,
                    'avg_response_seconds' => $row['avg_response_seconds'],
                    'correct_answers' => $row['correct_answers'],
                    'best_time_seconds' => $row['best_time_seconds'],
                    'is_current_user' => $row['user_id'] === (int) $user->id,
                ];
            }

            $page = max(1, (int) ($validated['page'] ?? 1));
            $perPage = min(50, max(1, (int) ($validated['per_page'] ?? 20)));
            $total = count($ranked);
            $paged = array_slice($ranked, ($page - 1) * $perPage, $perPage);

            // The requester's position + previous-window delta (positive = climbed).
            $meRow = null;
            $meRank = null;
            foreach ($ranked as $index => $row) {
                if ($row['user_id'] === (int) $user->id) {
                    $meRow = $row;
                    $meRank = $index + 1;
                    break;
                }
            }

            $previousRank = null;
            if ($period !== LeagueLeaderboard::PERIOD_ALL_TIME) {
                $previousStart = $this->previousPeriodStart($period);
                if ($previousStart !== null) {
                    $previousRows = $this->speedStats(
                        $qualifying,
                        Carbon::parse($previousStart),
                        $start->copy()->subSecond(),
                        $minCorrect
                    );
                    foreach ($previousRows as $index => $row) {
                        if ($row['user_id'] === (int) $user->id) {
                            $previousRank = $index + 1;
                            break;
                        }
                    }
                }
            }

            $rankDelta = ($meRank !== null && $previousRank !== null)
                ? $previousRank - $meRank
                : null;

            return $this->successResponse([
                'league_id' => (int) $leagueId,
                'period' => $period,
                'period_start' => $start->toDateString(),
                'period_end' => $end->toDateString(),
                'metric' => 'avg_response_seconds',
                'leaderboard' => [
                    'current_page' => $page,
                    'per_page' => $perPage,
                    'total' => $total,
                    'total_pages' => (int) ceil($total / $perPage),
                    'data' => array_values($paged),
                ],
                'me' => [
                    'user_id' => (int) $user->id,
                    'rank' => $meRank,
                    'avg_response_seconds' => $meRow['avg_response_seconds'] ?? null,
                    'correct_answers' => $meRow['correct_answers'] ?? 0,
                    'rank_delta' => $rankDelta,
                    'is_current_user' => true,
                ],
            ], 'Fastest correct answers');
        } catch (ValidationException $e) {
            return $this->validationErrorResponse($e->errors());
        } catch (\Throwable $e) {
            return $this->engineErrorResponse($e);
        }
    }

    /**
     * Per-student speed stats from answers given inside a window.
     * Returns rows sorted by avg_response_seconds ascending (ties by more
     * correct answers first). Response time per question is the gap between
     * consecutive answered_at values within the same attempt (any answer —
     * correct or not — participates in the chain so wrong answers split the
     * deltas correctly); an attempt's first in-window answer is measured
     * from its started_at. Only deltas ending at a correct answer count.
     */
    private function speedStats(array $qualifying, Carbon $start, Carbon $end, int $minCorrect): array
    {
        if (empty($qualifying)) {
            return [];
        }

        $answers = Answer::query()
            ->select('quiz_engine_answers.*', 'quiz_engine_attempts.student_id', 'quiz_engine_attempts.started_at')
            ->join('quiz_engine_attempts', 'quiz_engine_answers.attempt_id', '=', 'quiz_engine_attempts.id')
            ->whereIn('quiz_engine_attempts.student_id', $qualifying)
            ->where('quiz_engine_attempts.status', 'submitted')
            ->whereBetween('quiz_engine_answers.answered_at', [$start, $end])
            ->orderBy('quiz_engine_attempts.student_id')
            ->orderBy('quiz_engine_answers.attempt_id')
            ->orderBy('quiz_engine_answers.answered_at')
            ->get();

        $times = []; // user_id => array of per-question seconds (correct answers only)
        $prevKey = null;
        $prevAnsweredAt = null;
        foreach ($answers as $answer) {
            $key = $answer->student_id . '|' . $answer->attempt_id;
            if ($key !== $prevKey) {
                // First answer of an attempt — measured from its start.
                $prevKey = $key;
                $prevAnsweredAt = Carbon::parse($answer->started_at);
            }
            $answeredAt = Carbon::parse($answer->answered_at);
            $seconds = $answeredAt->diffInSeconds($prevAnsweredAt, true);
            $prevAnsweredAt = $answeredAt;
            // The chain spans every answer; only the gaps ending at a CORRECT
            // answer count toward the speed score.
            if ($answer->is_correct && $seconds >= 0 && $seconds <= 1800) {
                $times[(int) $answer->student_id][] = $seconds;
            }
        }

        $rows = [];
        foreach ($times as $userId => $userTimes) {
            if (count($userTimes) < $minCorrect) {
                continue;
            }
            $rows[] = [
                'user_id' => $userId,
                'avg_response_seconds' => round(array_sum($userTimes) / count($userTimes), 1),
                'correct_answers' => count($userTimes),
                'best_time_seconds' => round(min($userTimes), 1),
            ];
        }

        usort($rows, function ($a, $b) {
            $bySpeed = $a['avg_response_seconds'] <=> $b['avg_response_seconds'];
            if ($bySpeed !== 0) {
                return $bySpeed;
            }
            return $b['correct_answers'] <=> $a['correct_answers'];
        });

        return $rows;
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
            LeagueLeaderboard::PERIOD_YEARLY => [now()->startOfYear(), now()->endOfYear()],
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
            LeagueLeaderboard::PERIOD_YEARLY => now()->subYear()->startOfYear()->toDateString(),
            default => null,
        };
    }

    /**
     * Streak leaderboard (GET /quiz-engine/leaderboard/streak).
     *
     * Ranks students by current_streak (descending), tie-broken by longest
     * streak then user id — deterministic and derived directly from the
     * existing `streaks` table, no new table. Correctness of streaks is
     * guaranteed by QuizEngineService::updateStreak (calendar-day, one
     * increment per day).
     */
    public function streakLeaderboard(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'limit' => 'nullable|integer|min:1|max:100',
                'min_streak' => 'nullable|integer|min:1',
            ]);

            $user = $request->user();
            $limit = min(100, max(1, (int) ($validated['limit'] ?? 50)));
            $minStreak = max(1, (int) ($validated['min_streak'] ?? 1));

            $rows = Streak::with('user')
                ->where('current_streak', '>=', $minStreak)
                ->orderByDesc('current_streak')
                ->orderByDesc('longest_streak')
                ->orderBy('user_id')
                ->limit($limit)
                ->get();

            $ranked = $rows->values()->map(function ($streak, $index) use ($user) {
                return [
                    'rank' => $index + 1,
                    'user_id' => (int) $streak->user_id,
                    'name' => $streak->user?->name,
                    'avatar' => $streak->user?->avatar,
                    'current_streak' => (int) $streak->current_streak,
                    'longest_streak' => (int) $streak->longest_streak,
                    'last_active_date' => $streak->last_active_date?->toDateString(),
                    'is_current_user' => (int) $streak->user_id === (int) $user->id,
                ];
            });

            $myRank = null;
            foreach ($ranked as $row) {
                if ($row['is_current_user']) {
                    $myRank = $row['rank'];
                    break;
                }
            }

            return $this->successResponse([
                'metric' => 'current_streak',
                'leaderboard' => $ranked,
                'me' => [
                    'rank' => $myRank,
                    'is_current_user' => true,
                ],
            ], 'Streak leaderboard');
        } catch (ValidationException $e) {
            return $this->validationErrorResponse($e->errors());
        } catch (\Throwable $e) {
            return $this->engineErrorResponse($e);
        }
    }
}
