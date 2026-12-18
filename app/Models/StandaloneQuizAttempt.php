<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StandaloneQuizAttempt extends Model
{
    protected $table = 'standalone_quiz_attempts';
    protected $fillable = ['quiz_id', 'user_id', 'attempt_number', 'status', 'started_at', 'submitted_at', 'score', 'max_score', 'correct_count', 'total_questions', 'duration_seconds'];
    protected $casts = ['started_at' => 'datetime', 'submitted_at' => 'datetime', 'score' => 'decimal:2', 'max_score' => 'decimal:2'];

    public function quiz() { return $this->belongsTo(StandaloneQuiz::class, 'quiz_id')->withTrashed(); }
    public function user() { return $this->belongsTo(User::class); }
    public function answers() { return $this->hasMany(StandaloneQuizAnswer::class, 'attempt_id'); }
}
