<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Per-student consecutive-day participation streak.
 *
 * A streak measures CONTINUOUS QUIZ PARTICIPATION (a finalized attempt counts,
 * regardless of score) — it does NOT measure consecutive correct answers.
 * Updated lazily inside the quiz finalization pipeline.
 */
class Streak extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'current_streak',
        'longest_streak',
        'last_active_date',
        'freezes_available',
        'freezes_used_total',
        'last_freeze_used_on',
    ];

    protected $casts = [
        'current_streak' => 'integer',
        'longest_streak' => 'integer',
        'last_active_date' => 'date',
        'freezes_available' => 'integer',
        'freezes_used_total' => 'integer',
        'last_freeze_used_on' => 'date',
    ];

    /**
     * The streak as the student should see it today. A stored streak whose
     * last active day is too far back (more missed days than freezes can
     * cover) is already broken, even though the row still holds the old
     * number until the next quiz resets it.
     */
    public function effectiveCurrent(?\Illuminate\Support\Carbon $today = null): int
    {
        if (! $this->last_active_date) {
            return 0;
        }

        $today = ($today ?? now())->copy()->startOfDay();
        $missed = (int) $this->last_active_date->copy()->startOfDay()->diffInDays($today) - 1;

        if ($missed <= 0) {
            return (int) $this->current_streak;
        }

        return $missed <= (int) ($this->freezes_available ?? 0) ? (int) $this->current_streak : 0;
    }

    /** True when the streak is alive but the student hasn't played today. */
    public function isAtRisk(?\Illuminate\Support\Carbon $today = null): bool
    {
        $today = ($today ?? now())->copy()->startOfDay();

        return $this->effectiveCurrent($today) > 0
            && $this->last_active_date
            && $this->last_active_date->lt($today);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
