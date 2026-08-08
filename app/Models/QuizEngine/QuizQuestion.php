<?php

namespace App\Models\QuizEngine;

use App\Models\Question;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Pivot row reflecting the persisted, ordered question set of a quiz.
 */
class QuizQuestion extends Model
{
    protected $table = 'quiz_engine_quiz_questions';

    protected $fillable = ['quiz_id', 'question_id', 'position', 'points'];

    protected $casts = [
        'position' => 'integer',
        'points' => 'integer',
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