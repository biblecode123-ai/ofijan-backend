<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Quiz Leaderboard Model
 * 
 * Time-based leaderboards for Quiz category:
 * - Daily: Points earned today
 * - Weekly: Points earned this week
 * - Monthly: Points earned this month
 * 
 * Points calculated based on quiz performance with question weights
 * Only premium users are ranked
 */
class QuizLeaderboard extends Model
{
    use HasFactory;

    protected $table = 'quiz_leaderboards';

    protected $fillable = [
        'user_id',
        'total_points',
        'correct_answers',
        'incorrect_answers',
        'quizzes_attempted',
        'accuracy_rate',
        'period_start',
        'period_end',
        'period_type', // daily, weekly, monthly
        'rank',
    ];

    protected $casts = [
        'total_points' => 'integer',
        'correct_answers' => 'integer',
        'incorrect_answers' => 'integer',
        'quizzes_attempted' => 'integer',
        'accuracy_rate' => 'decimal:2',
        'period_start' => 'date',
        'period_end' => 'date',
        'rank' => 'integer',
    ];

    /**
     * Get the user for this leaderboard entry
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope: Daily leaderboard
     */
    public function scopeDaily($query)
    {
        return $query->where('period_type', 'daily');
    }

    /**
     * Scope: Weekly leaderboard
     */
    public function scopeWeekly($query)
    {
        return $query->where('period_type', 'weekly');
    }

    /**
     * Scope: Monthly leaderboard
     */
    public function scopeMonthly($query)
    {
        return $query->where('period_type', 'monthly');
    }

    /**
     * Scope: Current period
     */
    public function scopeCurrent($query)
    {
        return $query->whereDate('period_start', '<=', now())
            ->whereDate('period_end', '>=', now());
    }

    /**
     * Scope: Order by rank
     */
    public function scopeRanked($query)
    {
        return $query->orderBy('rank', 'asc');
    }

    /**
     * Add points to this leaderboard entry
     */
    public function addPoints(int $points, int $correct = 0, int $incorrect = 0): void
    {
        $this->total_points += $points;
        $this->correct_answers += $correct;
        $this->incorrect_answers += $incorrect;
        $this->quizzes_attempted++;
        
        // Recalculate accuracy
        $total = $this->correct_answers + $this->incorrect_answers;
        $this->accuracy_rate = $total > 0 ? (float) round(($this->correct_answers / $total) * 100, 2) : (float) 0.00;
        
        $this->save();
    }

    /**
     * Get formatted accuracy rate
     */
    public function getFormattedAccuracy(): string
    {
        return number_format((float) $this->accuracy_rate, 1) . '%';
    }

    /**
     * Calculate and update rank within period. Dense ranking: entries with
     * equal total_points share the same rank, and every row (including tied
     * ones) is updated.
     */
    public static function recalculateRanks(string $periodType, string $periodStart): void
    {
        $entries = static::where('period_type', $periodType)
            ->whereDate('period_start', $periodStart)
            ->orderBy('total_points', 'desc')
            ->orderBy('accuracy_rate', 'desc')
            ->get();

        $rank = 1;
        $prevPoints = null;
        foreach ($entries as $entry) {
            if ($prevPoints !== null && (int) $entry->total_points < (int) $prevPoints) {
                $rank++;
            }
            $entry->update(['rank' => $rank]);
            $prevPoints = $entry->total_points;
        }
    }
}
