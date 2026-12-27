<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StandaloneQuizAnswer extends Model
{
    protected $table = 'standalone_quiz_answers';
    protected $fillable = ['attempt_id', 'question_id', 'selected_option_ids', 'answer_text', 'answer_pairs', 'is_correct', 'points_awarded', 'answered_at', 'time_taken_seconds', 'first_answered_at', 'answer_change_count'];
    protected $casts = ['selected_option_ids' => 'array', 'answer_pairs' => 'array', 'is_correct' => 'boolean', 'points_awarded' => 'decimal:2', 'answered_at' => 'datetime', 'first_answered_at' => 'datetime', 'time_taken_seconds' => 'integer', 'answer_change_count' => 'integer'];

    public function attempt() { return $this->belongsTo(StandaloneQuizAttempt::class, 'attempt_id'); }
    public function question() { return $this->belongsTo(StandaloneQuizQuestion::class, 'question_id'); }
}
