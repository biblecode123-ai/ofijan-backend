<?php

namespace App\Models\QuizEngine;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $league_id
 * @property int $user_id
 * @property string $period_type
 * @property string $period_start
 * @property string $period_end
 * @property int $total_xp
 * @property int $quizzes_completed
 * @property int|null $rank
 */
class LeagueLeaderboard extends Model
{
    use HasFactory;

    protected $table = 'league_leaderboards';

    public const PERIOD_DAILY = 'daily';
    public const PERIOD_WEEKLY = 'weekly';
    public const PERIOD_MONTHLY = 'monthly';
    public const PERIOD_YEARLY = 'yearly';
    public const PERIOD_ALL_TIME = 'all_time';

    public const PERIODS = [
        self::PERIOD_DAILY,
        self::PERIOD_WEEKLY,
        self::PERIOD_MONTHLY,
        self::PERIOD_YEARLY,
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
    ];

    protected $casts = [
        'period_start' => 'date',
        'period_end' => 'date',
        'total_xp' => 'integer',
        'quizzes_completed' => 'integer',
        'rank' => 'integer',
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
     * Recalculate rank (1 = most XP) within a league period. Mirrors
     * QuizLeaderboard::recalculateRanks.
     */
    public static function recalculateRanks(int $leagueId, string $periodType, string $periodStart): void
    {
        $entries = static::where('league_id', $leagueId)
            ->where('period_type', $periodType)
            ->whereDate('period_start', $periodStart)
            ->orderByDesc('total_xp')
            ->orderByDesc('quizzes_completed')
            ->get();

        $rank = 1;
        foreach ($entries as $entry) {
            $entry->update(['rank' => $rank]);
            $rank++;
        }
    }
}
