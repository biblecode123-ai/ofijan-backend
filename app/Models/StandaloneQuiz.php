<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StandaloneQuiz extends Model
{
    use SoftDeletes;

    protected $table = 'standalone_quizzes';

    protected $fillable = [
        'title', 'slug', 'description', 'instructions', 'status', 'quiz_type', 'league_id',
        'duration_seconds', 'max_attempts', 'xp_reward', 'shuffle_questions', 'shuffle_options',
        'show_correct_answers', 'show_explanations', 'starts_at', 'ends_at',
        'created_by', 'published_at',
    ];

    protected $casts = [
        'league_id' => 'integer',
        'xp_reward' => 'integer',
        'duration_seconds' => 'integer',
        'max_attempts' => 'integer',
        'shuffle_questions' => 'boolean',
        'shuffle_options' => 'boolean',
        'show_correct_answers' => 'boolean',
        'show_explanations' => 'boolean',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'published_at' => 'datetime',
    ];

    /** The league whose XP, streak and leaderboard this quiz counts toward. */
    public function league() { return $this->belongsTo(League::class, 'league_id'); }
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
    public function questions() { return $this->hasMany(StandaloneQuizQuestion::class, 'quiz_id')->orderBy('sort_order'); }
    public function attempts() { return $this->hasMany(StandaloneQuizAttempt::class, 'quiz_id'); }

    public function isAvailable(): bool
    {
        $now = now();
        return $this->status === 'published'
            && (! $this->starts_at || $now->gte($this->starts_at))
            && (! $this->ends_at || $now->lte($this->ends_at));
    }
}
