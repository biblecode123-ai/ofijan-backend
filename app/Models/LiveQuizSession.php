<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * One run of a live quiz show. The host moves it through
 * lobby -> question -> reveal -> leaderboard -> ... -> ended.
 */
class LiveQuizSession extends Model
{
    public const LOBBY = 'lobby';
    public const QUESTION = 'question';
    public const REVEAL = 'reveal';
    public const LEADERBOARD = 'leaderboard';
    public const ENDED = 'ended';

    protected $fillable = [
        'code', 'quiz_id', 'league_id', 'host_id', 'status', 'question_ids', 'current_index',
        'phase_started_at', 'question_ends_at', 'default_seconds', 'auto_advance', 'allow_tiktok',
        'tiktok_delay_seconds', 'bridge_token_hash', 'started_at', 'ended_at', 'xp_awarded_at',
    ];

    protected $hidden = ['bridge_token_hash'];

    protected $casts = [
        'question_ids' => 'array',
        'current_index' => 'integer',
        'default_seconds' => 'integer',
        'tiktok_delay_seconds' => 'integer',
        'auto_advance' => 'boolean',
        'allow_tiktok' => 'boolean',
        'phase_started_at' => 'datetime',
        'question_ends_at' => 'datetime',
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
        'xp_awarded_at' => 'datetime',
    ];

    public function quiz() { return $this->belongsTo(StandaloneQuiz::class, 'quiz_id'); }
    public function league() { return $this->belongsTo(League::class); }
    public function host() { return $this->belongsTo(User::class, 'host_id'); }
    public function players() { return $this->hasMany(LiveQuizPlayer::class, 'session_id'); }
    public function answers() { return $this->hasMany(LiveQuizAnswer::class, 'session_id'); }

    public function questionCount(): int
    {
        return count($this->question_ids ?? []);
    }

    public function currentQuestionId(): ?int
    {
        $ids = $this->question_ids ?? [];

        return $this->current_index >= 0 && isset($ids[$this->current_index]) ? (int) $ids[$this->current_index] : null;
    }

    public function isLastQuestion(): bool
    {
        return $this->current_index >= $this->questionCount() - 1;
    }

    public function isOpen(): bool
    {
        return $this->status !== self::ENDED;
    }
}
