<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** One player's first answer to one question of a live quiz show. */
class LiveQuizAnswer extends Model
{
    protected $fillable = [
        'session_id', 'player_id', 'question_id', 'option_id', 'is_correct', 'points', 'response_ms',
    ];

    protected $casts = [
        'question_id' => 'integer',
        'option_id' => 'integer',
        'is_correct' => 'boolean',
        'points' => 'integer',
        'response_ms' => 'integer',
    ];

    public function player() { return $this->belongsTo(LiveQuizPlayer::class, 'player_id'); }
}
