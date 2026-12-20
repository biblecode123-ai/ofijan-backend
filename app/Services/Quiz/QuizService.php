<?php

namespace App\Services\Quiz;

use App\Models\League;
use App\Models\LeagueLeaderboard;
use App\Models\LeagueMembership;
use App\Models\Streak;
use App\Models\StreakMilestone;
use App\Models\XpAward;
use Illuminate\Database\QueryException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Shared quiz gamification: the XP ledger, the daily participation streak
 * with freezes and milestones, quiz bonuses, and league contributions,
 * boards and ranks.
 *
 * Quizzes are standalone quizzes (StandaloneQuizRewards) and live quiz
 * shows (LiveQuizService); both feed XP, streaks and leagues through this
 * service, with the rules set on the CMS Quiz Rules page.
 *
 * The server is the only source of truth for XP, streaks, league points and
 * ranks. The frontend never supplies any of these values.
 */
class QuizService
{
    public const GENERAL_PERIODS = ['daily', 'weekly', 'monthly', 'yearly', 'all_time'];

    /* ------------------------------------------------------------------
     | Streak + milestones
     | ------------------------------------------------------------------ */

    public function recordParticipation(int $userId): array
    {
        $freezes = static::supportsStreakFreezes();

        // Lock the streak row so two concurrent finalizes (different quiz
        // attempts, same student) serialize their read-modify-write.
        $streak = Streak::where('user_id', $userId)->lockForUpdate()->first();

        if (! $streak) {
            try {
                $streak = Streak::create([
                    'user_id' => $userId,
                    'current_streak' => 0,
                    'longest_streak' => 0,
                ]);
            } catch (QueryException $e) {
                // Another concurrent finalize created it first.
                if (! static::isDuplicateKeyError($e)) {
                    throw $e;
                }
                $streak = Streak::where('user_id', $userId)->lockForUpdate()->first();
            }
        }

        $today = now()->startOfDay();
        $last = $streak->last_active_date ? $streak->last_active_date->copy()->startOfDay() : null;
        $freezesUsed = 0;

        if ($last && $last->equalTo($today)) {
            // Already counted today — no change.
        } elseif ($last && $last->lt($today)) {
            $missed = (int) $last->diffInDays($today) - 1;
            $available = $freezes ? (int) $streak->freezes_available : 0;

            if ($missed === 0) {
                $streak->current_streak = (int) $streak->current_streak + 1;
            } elseif ($missed <= $available && (int) $streak->current_streak > 0) {
                // Streak freeze (Duolingo): each freeze covers one missed
                // day, so the streak carries on instead of resetting.
                $freezesUsed = $missed;
                $streak->freezes_available = $available - $missed;
                $streak->freezes_used_total = (int) $streak->freezes_used_total + $missed;
                $streak->last_freeze_used_on = $today->copy()->subDay()->toDateString();
                $streak->current_streak = (int) $streak->current_streak + 1;
            } else {
                $streak->current_streak = 1;
            }
        } else {
            // First participation (or a clock oddity): start a new streak.
            $streak->current_streak = 1;
        }

        $streak->longest_streak = max((int) $streak->longest_streak, (int) $streak->current_streak);
        $streak->last_active_date = $today->toDateString();
        $streak->save();

        return [
            'current_streak' => (int) $streak->current_streak,
            'longest_streak' => (int) $streak->longest_streak,
            'last_active_date' => $today->toDateString(),
            'freezes_available' => $freezes ? (int) $streak->freezes_available : 0,
            'freezes_used_now' => $freezesUsed,
        ];
    }

    /**
     * Award a streak milestone when the current streak hits a configured
     * milestone. Idempotent per streak cycle: a milestone can only be earned
     * again after the streak resets and a new cycle reaches it again.
     * A milestone can also grant streak freezes, up to the configured cap.
     *
     * @return array{awarded: bool, xp: int, freezes: int, milestone: ?array}
     */
    public function awardMilestone(int $userId, array $streak): array
    {
        $current = (int) ($streak['current_streak'] ?? 0);
        $none = ['awarded' => false, 'xp' => 0, 'freezes' => 0, 'milestone' => null];

        if ($current < 1) {
            return $none;
        }

        $milestone = StreakMilestone::where('is_active', true)
            ->where('required_days', $current)
            ->first();

        if (! $milestone) {
            return $none;
        }

        // Cycle start = the day this streak run began.
        $cycleStart = Carbon::parse($streak['last_active_date'])
            ->subDays($current - 1)
            ->toDateString();

        $key = "streak_milestone:{$userId}:{$milestone->id}:{$cycleStart}";

        $awarded = $this->award([
            'user_id' => $userId,
            'source_type' => XpAward::SOURCE_STREAK_MILESTONE,
            'source_id' => $milestone->id,
            'xp_amount' => (int) $milestone->reward_xp,
            'description' => "{$milestone->name} streak milestone",
            'idempotency_key' => $key,
        ]);

        $freezesGranted = 0;
        if ($awarded && static::supportsStreakFreezes() && (int) ($milestone->reward_freezes ?? 0) > 0) {
            $cap = QuizRules::int('quiz_streak_freeze_max');
            $row = Streak::where('user_id', $userId)->lockForUpdate()->first();
            if ($row) {
                $before = (int) $row->freezes_available;
                $row->freezes_available = min($cap, $before + (int) $milestone->reward_freezes);
                $row->save();
                $freezesGranted = max(0, (int) $row->freezes_available - $before);
            }
        }

        return [
            'awarded' => $awarded,
            'xp' => $awarded ? (int) $milestone->reward_xp : 0,
            'freezes' => $freezesGranted,
            'milestone' => $awarded ? [
                'id' => $milestone->id,
                'name' => $milestone->name,
                'required_days' => $milestone->required_days,
                'reward_xp' => (int) $milestone->reward_xp,
                'reward_freezes' => (int) ($milestone->reward_freezes ?? 0),
            ] : null,
        ];
    }

    /* ------------------------------------------------------------------
     | Quiz bonuses
     | ------------------------------------------------------------------ */

    /**
     * Bonus amounts for any quiz (exam-based or standalone), from the
     * correctness of each question in the quiz's order and the time used.
     *
     * @param  bool[]  $correctInOrder  correctness of each question, in quiz order
     * @param  ?int  $usedSeconds  server-measured time used; null when unknown or the time ran out
     * @param  ?int  $finishXp  per-quiz override for the "Quiz finished" XP
     */
    public function planBonuses(array $correctInOrder, int $total, int $correct, int $durationSeconds, ?int $usedSeconds, ?int $finishXp = null): array
    {
        $bonuses = [];

        $bonuses[] = [
            'type' => XpAward::SOURCE_QUIZ_COMPLETED,
            'label' => 'Quiz finished',
            'xp' => $finishXp ?? QuizRules::int('quiz_participation_xp'),
        ];

        // Answer streak: +N for each correct answer from the third in a row.
        $perAnswer = QuizRules::int('quiz_answer_streak_xp');
        $run = 0;
        $streakXp = 0;
        $bestRun = 0;
        foreach ($correctInOrder as $isCorrect) {
            if ($isCorrect) {
                $run++;
                $bestRun = max($bestRun, $run);
                if ($run >= 3) {
                    $streakXp += $perAnswer;
                }
            } else {
                $run = 0;
            }
        }
        $bonuses[] = [
            'type' => XpAward::SOURCE_ANSWER_STREAK,
            'label' => $bestRun >= 3 ? "{$bestRun} correct in a row" : 'Answer streak',
            'xp' => min($streakXp, QuizRules::int('quiz_answer_streak_max_xp')),
        ];

        // Speed: share of the quiz time left, scaled by accuracy.
        $accuracy = $total > 0 ? $correct / $total : 0.0;
        $speedXp = 0;
        if ($durationSeconds > 0 && $usedSeconds !== null
            && $accuracy * 100 >= QuizRules::int('quiz_speed_bonus_min_accuracy') && $correct > 0) {
            $left = max(0.0, 1 - ($usedSeconds / $durationSeconds));
            $speedXp = (int) round(QuizRules::int('quiz_speed_bonus_max_xp') * $left * $accuracy);
        }
        $bonuses[] = [
            'type' => XpAward::SOURCE_SPEED_BONUS,
            'label' => 'Speed bonus',
            'xp' => $speedXp,
        ];

        $bonuses[] = [
            'type' => XpAward::SOURCE_PERFECT_SCORE,
            'label' => 'Perfect score',
            'xp' => ($total > 0 && $correct >= $total) ? QuizRules::int('quiz_perfect_score_xp') : 0,
        ];

        return $bonuses;
    }

    private static ?bool $freezeColumns = null;

    /** Streak freezes need the 2026_12_20 migration; skip them until it has run. */
    public static function supportsStreakFreezes(): bool
    {
        return static::$freezeColumns ??= \Illuminate\Support\Facades\Schema::hasColumn('streaks', 'freezes_available');
    }

    /* ------------------------------------------------------------------
     | League contribution
     | ------------------------------------------------------------------ */

    /**
     * Adds one finished quiz's XP to a league for an active member: the
     * membership totals and every leaderboard window. Shared by exam-based
     * and standalone quizzes.
     *
     * @return array{league: ?array, points: int}
     */
    public function contributeToLeague(League $league, int $userId, int $xp): array
    {
        $none = ['league' => null, 'points' => 0];
        $questionXp = $xp;
        if ($questionXp <= 0 || ! $league->is_active) {
            return $none;
        }

        $membership = LeagueMembership::where('user_id', $userId)
            ->where('league_id', $league->id)
            ->where('is_active', true)
            ->first();

        if (! $membership) {
            return $none;
        }

        // Running totals on the membership.
        $membership->total_xp_earned = (int) $membership->total_xp_earned + $questionXp;
        $membership->quizzes_completed = (int) $membership->quizzes_completed + 1;
        $membership->save();

        // Per-period leaderboard rows (upsert, unique keyed per window).
        foreach ($this->leaguePeriodWindows() as $period => [$start, $end]) {
            $this->upsertLeagueRow($league->id, $userId, $period, $start, $end, $questionXp);
        }

        // Recalculate ranks for every window the row touched.
        foreach ($this->leaguePeriodWindows() as $period => [$start, $end]) {
            LeagueLeaderboard::recalculateRanks($league->id, $period, $start->toDateString());
        }

        return [
            'league' => [
                'id' => $league->id,
                'name' => $league->name,
                'slug' => $league->slug,
            ],
            'points' => $questionXp,
        ];
    }

    /**
     * The league a quiz's XP should be stamped with, or null unless the
     * student is an active member of that league.
     */
    /** The league if it is active and the student is an active member of it, else null. */
    public function activeLeagueFor(int $userId, ?int $leagueId): ?League
    {
        if (! $leagueId) {
            return null;
        }

        $league = League::find($leagueId);
        if (! $league || ! $league->is_active) {
            return null;
        }

        $member = LeagueMembership::where('user_id', $userId)
            ->where('league_id', $leagueId)
            ->where('is_active', true)
            ->exists();

        return $member ? $league : null;
    }

    /**
     * Atomically upsert a league leaderboard row. Two concurrent finalizes of
     * different attempts in the same league must not lost-update total_xp or
     * abort on a duplicate insert, so the row is incremented with an atomic
     * UPDATE first and the INSERT path catches a concurrent winner.
     */
    private function upsertLeagueRow(int $leagueId, int $userId, string $period, Carbon $start, Carbon $end, int $xp): void
    {
        $key = [
            'league_id' => $leagueId,
            'user_id' => $userId,
            'period_type' => $period,
            'period_start' => $start->toDateString(),
        ];

        try {
            $updated = LeagueLeaderboard::where($key)->increment('total_xp', $xp);

            if ($updated === 0) {
                LeagueLeaderboard::create(array_merge($key, [
                    'period_end' => $end->toDateString(),
                    'total_xp' => $xp,
                    'quizzes_completed' => 1,
                ]));
            } else {
                LeagueLeaderboard::where($key)->increment('quizzes_completed');
            }
        } catch (QueryException $e) {
            if (! static::isDuplicateKeyError($e)) {
                throw $e;
            }

            // A concurrent finalize inserted the row first — fold in our XP.
            LeagueLeaderboard::where($key)->increment('total_xp', $xp);
            LeagueLeaderboard::where($key)->increment('quizzes_completed');
        }
    }

    /* ------------------------------------------------------------------
     | Leaderboards & ranks (computed server-side)
     | ------------------------------------------------------------------ */

    public function generalLeaderboard(string $period = 'all_time', int $limit = 50): array
    {
        return $this->generalLeaderboardPage($period, 1, max(1, min($limit, 200)))['rows'];
    }

    /**
     * One page of the overall XP board. Ranks are shared on ties (1, 2, 2, 4)
     * and stay correct across pages: a page that starts inside a tie keeps
     * the tie's rank.
     *
     * @return array{rows: array<int, array{rank: int, user_id: int, total_xp: int, awards: int, quizzes: int}>, total: int, page: int, per_page: int, last_page: int}
     */
    public function generalLeaderboardPage(string $period = 'all_time', int $page = 1, int $perPage = 10): array
    {
        $perPage = max(1, min($perPage, 200));
        $page = max(1, $page);

        $totals = function () use ($period) {
            $query = XpAward::query();
            if ($period !== 'all_time') {
                $query->whereBetween('created_at', $this->periodRange($period));
            }

            return $query->groupBy('user_id');
        };

        $total = DB::query()->fromSub($totals()->select('user_id'), 'players')->count();
        $lastPage = max(1, (int) ceil($total / $perPage));
        $offset = ($page - 1) * $perPage;

        $rows = $totals()
            ->selectRaw('user_id, SUM(xp_amount) as total_xp, COUNT(*) as awards, '.self::QUIZZES_PLAYED_SQL.' as quizzes')
            ->orderByDesc('total_xp')
            ->orderBy('user_id')
            ->offset($offset)
            ->limit($perPage)
            ->get();

        $ranked = [];
        $rank = 0;
        $lastTotal = null;
        foreach ($rows as $index => $row) {
            $xp = (int) $row->total_xp;
            if ($lastTotal === null) {
                // Students above this page with more XP decide the first rank.
                $rank = 1 + DB::query()->fromSub(
                    $totals()->select('user_id')->havingRaw('SUM(xp_amount) > ?', [$xp]),
                    'ahead'
                )->count();
            } elseif ($xp < $lastTotal) {
                $rank = $offset + $index + 1;
            }
            $lastTotal = $xp;

            $ranked[] = [
                'rank' => $rank,
                'user_id' => (int) $row->user_id,
                'total_xp' => $xp,
                'awards' => (int) $row->awards,
                'quizzes' => (int) $row->quizzes,
            ];
        }

        return ['rows' => $ranked, 'total' => $total, 'page' => $page, 'per_page' => $perPage, 'last_page' => $lastPage];
    }

    /**
     * Quizzes behind a set of XP awards: one per rewarded play, read from the
     * ledger keys (standalone attempt "squiz:{id}:…", live show "live:{id}:…",
     * old exam-quiz attempt "quiz:{id}:…"). Milestone XP is not a quiz.
     */
    public const QUIZZES_PLAYED_SQL = "COUNT(DISTINCT CASE WHEN idempotency_key LIKE 'squiz:%' OR idempotency_key LIKE 'live:%' OR idempotency_key LIKE 'quiz:%' THEN SUBSTRING_INDEX(idempotency_key, ':', 2) END)";

    /**
     * One student's place on the overall XP board for a period: rank (0 when
     * they have no XP yet), XP, quizzes played, and how many students have XP.
     *
     * @return array{rank: int, total_xp: int, quizzes: int, players: int}
     */
    public function generalStanding(int $userId, string $period = 'all_time'): array
    {
        $query = XpAward::query();
        if ($period !== 'all_time') {
            $query->whereBetween('created_at', $this->periodRange($period));
        }
        $totals = $query->selectRaw('user_id, SUM(xp_amount) as total_xp, '.self::QUIZZES_PLAYED_SQL.' as quizzes')
            ->groupBy('user_id')
            ->orderByDesc('total_xp')
            ->get();

        $standing = ['rank' => 0, 'total_xp' => 0, 'quizzes' => 0, 'players' => $totals->count()];
        $position = 0;
        $lastTotal = null;
        $rank = 0;
        foreach ($totals as $row) {
            $position++;
            if ($lastTotal === null || (int) $row->total_xp < $lastTotal) {
                $rank = $position;
            }
            $lastTotal = (int) $row->total_xp;
            if ((int) $row->user_id === $userId) {
                $standing['rank'] = $rank;
                $standing['total_xp'] = (int) $row->total_xp;
                $standing['quizzes'] = (int) $row->quizzes;
                break;
            }
        }

        return $standing;
    }

    public function generalRank(int $userId, string $period = 'all_time'): int
    {
        $query = XpAward::query();
        if ($period !== 'all_time') {
            $query->whereBetween('created_at', $this->periodRange($period));
        }

        $totals = $query->selectRaw('user_id, SUM(xp_amount) as total_xp')
            ->groupBy('user_id')
            ->orderByDesc('total_xp')
            ->get();

        $position = 0;
        $lastTotal = null;
        $rank = 0;

        foreach ($totals as $row) {
            $position++;
            if ($lastTotal === null || (int) $row->total_xp < $lastTotal) {
                $rank = $position;
            }
            $lastTotal = (int) $row->total_xp;

            if ((int) $row->user_id === $userId) {
                return $rank;
            }
        }

        return 0; // no XP yet
    }

    public function leagueLeaderboard(League $league, string $period = 'all_time', int $limit = 50): array
    {
        return array_map(fn ($row) => [
            'rank' => $row['rank'],
            'previous_rank' => $row['previous_rank'],
            'movement' => $row['movement'],
            'user' => ['id' => $row['user_id'], 'name' => $row['name']],
            'total_xp' => $row['total_xp'],
            'quizzes_completed' => $row['quizzes_completed'],
        ], $this->leagueBoard($league, $period, $limit)['rows']);
    }

    /**
     * One league's board for a period window: ranked rows with movement,
     * the window dates and the number of students on it.
     *
     * @return array{period: string, period_start: string, period_end: string, total: int, rows: array}
     */
    public function leagueBoard(League $league, string $period = 'all_time', int $limit = 50, int $page = 1): array
    {
        $windows = $this->leaguePeriodWindows();
        [$start, $end] = $windows[$period] ?? $windows['all_time'];

        $base = LeagueLeaderboard::where('league_id', $league->id)
            ->where('period_type', $period)
            ->whereDate('period_start', $start->toDateString());

        $total = (clone $base)->count();

        $rows = $base->with('user:id,name')
            ->orderByDesc('total_xp')
            ->orderByDesc('quizzes_completed')
            ->orderBy('id')
            ->offset((max(1, $page) - 1) * max(1, min($limit, 200)))
            ->limit(max(1, min($limit, 200)))
            ->get()
            ->map(fn (LeagueLeaderboard $row) => [
                'rank' => (int) $row->rank,
                'previous_rank' => $row->previous_rank !== null ? (int) $row->previous_rank : null,
                'movement' => $row->movement(),
                'user_id' => (int) $row->user_id,
                'name' => $row->user?->name,
                'total_xp' => (int) $row->total_xp,
                'quizzes_completed' => (int) $row->quizzes_completed,
            ])
            ->values()
            ->toArray();

        return [
            'period' => $period,
            'period_start' => $start->toDateString(),
            'period_end' => $end->toDateString(),
            'total' => $total,
            'rows' => $rows,
        ];
    }

    /** The student's own row on a league board, or null. */
    public function leagueBoardRow(League $league, int $userId, string $period = 'all_time'): ?array
    {
        $windows = $this->leaguePeriodWindows();
        [$start] = $windows[$period] ?? $windows['all_time'];

        $row = LeagueLeaderboard::where('league_id', $league->id)
            ->where('user_id', $userId)
            ->where('period_type', $period)
            ->whereDate('period_start', $start->toDateString())
            ->with('user:id,name')
            ->first();

        return $row ? [
            'rank' => (int) $row->rank,
            'previous_rank' => $row->previous_rank !== null ? (int) $row->previous_rank : null,
            'movement' => $row->movement(),
            'user_id' => (int) $row->user_id,
            'name' => $row->user?->name,
            'total_xp' => (int) $row->total_xp,
            'quizzes_completed' => (int) $row->quizzes_completed,
        ] : null;
    }

    public function leagueRank(int $leagueId, int $userId, string $period = 'all_time'): ?int
    {
        [$start] = $this->leaguePeriodWindows()[$period] ?? $this->leaguePeriodWindows()['all_time'];

        $row = LeagueLeaderboard::where('league_id', $leagueId)
            ->where('user_id', $userId)
            ->where('period_type', $period)
            ->whereDate('period_start', $start->toDateString())
            ->first();

        return $row?->rank;
    }

    /* ------------------------------------------------------------------
     | XP history / totals
     | ------------------------------------------------------------------ */

    public function totalXp(int $userId): int
    {
        return (int) XpAward::where('user_id', $userId)->sum('xp_amount');
    }

    public function xpHistory(int $userId, int $limit = 50): array
    {
        return XpAward::where('user_id', $userId)
            ->with('exam:id,exam_title')
            ->with('league:id,name')
            ->orderByDesc('created_at')
            ->limit(max(1, min($limit, 200)))
            ->get()
            ->map(fn ($a) => [
                'id' => $a->id,
                'source_type' => $a->source_type,
                'source_id' => $a->source_id,
                'xp_amount' => (int) $a->xp_amount,
                'description' => $a->description,
                'exam' => $a->exam ? ['id' => $a->exam->id, 'title' => $a->exam->exam_title] : null,
                'league' => $a->league ? ['id' => $a->league->id, 'name' => $a->league->name] : null,
                'created_at' => $a->created_at,
            ])
            ->values()
            ->toArray();
    }

    /* ------------------------------------------------------------------
     | Helpers
     | ------------------------------------------------------------------ */

    /**
     * Insert an XP award, suppressing duplicates via the unique
     * idempotency_key.
     *
     * Two DIFFERENT attempts for the same user can finalize concurrently
     * (e.g. two quiz tabs) and reach the same milestone key. Under MySQL
     * REPEATABLE READ the pre-check cannot see the other transaction's
     * uncommitted row, so the INSERT itself is the real guard: a duplicate
     * key is caught and treated as "already awarded" instead of rolling
     * back the whole finalization.
     */
    /** Writes one XP ledger row once per idempotency key; false when it already exists. */
    public function awardXp(array $attributes): bool
    {
        return $this->award($attributes);
    }

    private function award(array $attributes): bool
    {
        if (XpAward::where('idempotency_key', $attributes['idempotency_key'])->exists()) {
            return false;
        }

        try {
            XpAward::create($attributes);

            return true;
        } catch (QueryException $e) {
            if (! static::isDuplicateKeyError($e)) {
                throw $e;
            }

            return false;
        }
    }

    /**
     * Whether a query exception is a unique-constraint violation.
     * MySQL error 1062, SQLite error 19.
     */
    private static function isDuplicateKeyError(QueryException $e): bool
    {
        $code = isset($e->errorInfo[1]) ? (int) $e->errorInfo[1] : 0;

        return $code === 1062 || $code === 19;
    }

    private function periodRange(string $period): array
    {
        return match ($period) {
            'daily' => [now()->startOfDay(), now()->endOfDay()],
            'weekly' => [now()->startOfWeek(), now()->endOfWeek()],
            'monthly' => [now()->startOfMonth(), now()->endOfMonth()],
            'yearly' => [now()->startOfYear(), now()->endOfYear()],
            default => [now()->startOfDay(), now()->endOfDay()],
        };
    }

    private function leaguePeriodWindows(): array
    {
        return [
            LeagueLeaderboard::PERIOD_DAILY => [now()->startOfDay(), now()->endOfDay()],
            LeagueLeaderboard::PERIOD_WEEKLY => [now()->startOfWeek(), now()->endOfWeek()],
            LeagueLeaderboard::PERIOD_MONTHLY => [now()->startOfMonth(), now()->endOfMonth()],
            LeagueLeaderboard::PERIOD_ALL_TIME => [Carbon::parse('2000-01-01'), now()->addYears(5)],
        ];
    }
}
