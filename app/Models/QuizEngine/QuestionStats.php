<?php

namespace App\Models\QuizEngine;

use App\Models\Question;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Per-question aggregate statistics for a quiz. Updated once per finalized attempt.
 */
class QuestionStats extends Model
{
    protected $table = 'quiz_engine_question_stats';

    public const UPDATED_AT = null;

    protected $fillable = ['quiz_id', 'question_id', 'total_attempts', 'correct_answers', 'wrong_answers'];

    protected $casts = [
        'total_attempts' => 'integer',
        'correct_answers' => 'integer',
        'wrong_answers' => 'integer',
    ];

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }
}