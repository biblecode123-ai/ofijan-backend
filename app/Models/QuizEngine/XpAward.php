<?php

namespace App\Models\QuizEngine;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $user_id
 * @property string $attempt_id
 * @property string $quiz_id
 * @property int|null $league_id
 * @property int $base_xp
 * @property int $difficulty_bonus_xp
 * @property int $completion_bonus_xp
 * @property int $streak_bonus_xp
 * @property int $total_xp
 * @property \Illuminate\Support\Carbon $awarded_at
 */
class XpAward extends Model
{
    use HasFactory;

    protected $table = 'quiz_engine_xp_awards';

    protected $fillable = [
        'user_id',
        'attempt_id',
        'quiz_id',
        'league_id',
        'base_xp',
        'difficulty_bonus_xp',
        'completion_bonus_xp',
        'speed_bonus_xp',
        'streak_bonus_xp',
        'total_xp',
        'awarded_at',
    ];

    protected $casts = [
        'base_xp' => 'integer',
        'difficulty_bonus_xp' => 'integer',
        'completion_bonus_xp' => 'integer',
        'speed_bonus_xp' => 'integer',
        'streak_bonus_xp' => 'integer',
        'total_xp' => 'integer',
        'awarded_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function attempt(): BelongsTo
    {
        return $this->belongsTo(Attempt::class);
    }

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    public function league(): BelongsTo
    {
        return $this->belongsTo(League::class);
    }
}
