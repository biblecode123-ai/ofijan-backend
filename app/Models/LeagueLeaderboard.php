<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Per-league, per-period XP leaderboard row.
 *
 * Rows are upserted on every qualifying quiz finalization and rebuilt from
 * the XP ledger (xp_awards) by the `quiz:leaderboards` command. Every League
 * has its OWN leaderboard — leagues are never merged.
 */
class LeagueLeaderboard extends Model
{
    use HasFactory;

    public const PERIOD_DAILY = 'daily';
    public const PERIOD_WEEKLY = 'weekly';
    public const PERIOD_MONTHLY = 'monthly';
    public const PERIOD_ALL_TIME = 'all_time';

    public const PERIODS = [
        self::PERIOD_DAILY,
        self::PERIOD_WEEKLY,
        self::PERIOD_MONTHLY,
        self::PERIOD_ALL_TIME,
    ];

    protected $fillable = [
        'league_id',
        'user_id',
        'period_type',
        'period_start',
        'period_end',
        'total_xp',
        'quizzes_completed',
        'rank',
        'previous_rank',
    ];

    protected $casts = [
        'total_xp' => 'integer',
        'quizzes_completed' => 'integer',
        'rank' => 'integer',
        'previous_rank' => 'integer',
        'period_start' => 'date',
        'period_end' => 'date',
    ];

    public function league(): BelongsTo
    {
        return $this->belongsTo(League::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Recalculate dense ranks (ties share a rank) for one league × period
     * window. The unique index (league_id, user_id, period_type, period_start)
     * guarantees a single row per student per window.
     */
    public static function recalculateRanks(int $leagueId, string $periodType, string $periodStart, array $carryPreviousRanks = []): void
    {
        $hasPrevious = static::hasPreviousRankColumn();

        // Ties on XP share a rank; quizzes completed and then the earliest
        // row break the order so the list is stable between refreshes.
        $rows = static::where('league_id', $leagueId)
            ->where('period_type', $periodType)
            ->whereDate('period_start', $periodStart)
            ->orderByDesc('total_xp')
            ->orderByDesc('quizzes_completed')
            ->orderBy('id')
            ->get();

        $position = 0;
        $lastXp = null;
        $rank = 0;

        foreach ($rows as $row) {
            $position++;
            if ($lastXp === null || $row->total_xp < $lastXp) {
                $rank = $position;
            }
            $lastXp = $row->total_xp;

            $changes = [];
            // A rebuild deletes and re-inserts rows; it hands over the old
            // ranks so movement arrows survive the rebuild.
            $old = $row->rank ?? ($carryPreviousRanks[$row->user_id] ?? null);

            if ((int) $row->rank !== $rank) {
                $changes['rank'] = $rank;
                if ($hasPrevious && $old !== null && (int) $old !== $rank) {
                    $changes['previous_rank'] = (int) $old;
                }
            }

            if ($changes) {
                $row->update($changes);
            }
        }
    }

    /**
     * Movement since the last change: positive = moved up, negative = moved
     * down, 0 = same place, null = new on this board.
     */
    public function movement(): ?int
    {
        if ($this->previous_rank === null || $this->rank === null) {
            return null;
        }

        return (int) $this->previous_rank - (int) $this->rank;
    }

    private static ?bool $previousColumn = null;

    public static function hasPreviousRankColumn(): bool
    {
        return static::$previousColumn ??= \Illuminate\Support\Facades\Schema::hasColumn('league_leaderboards', 'previous_rank');
    }
}
