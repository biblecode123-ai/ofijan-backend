<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** A player in a live quiz show: an Ofijan account (web) or a TikTok viewer. */
class LiveQuizPlayer extends Model
{
    public const SOURCE_WEB = 'web';
    public const SOURCE_TIKTOK = 'tiktok';

    protected $fillable = [
        'session_id', 'user_id', 'tiktok_user_id', 'source', 'display_name',
        'score', 'correct_count', 'answer_streak',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'score' => 'integer',
        'correct_count' => 'integer',
        'answer_streak' => 'integer',
    ];

    public function session() { return $this->belongsTo(LiveQuizSession::class, 'session_id'); }
    public function user() { return $this->belongsTo(User::class); }
    public function answers() { return $this->hasMany(LiveQuizAnswer::class, 'player_id'); }
}
