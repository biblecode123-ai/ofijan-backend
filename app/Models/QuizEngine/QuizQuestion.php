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

    protected $fillable = ['quiz_id', 'question_id', 'position', 'points', 'speed_xp_enabled', 'bonus_rules'];

    protected $casts = [
        'position' => 'integer',
        'points' => 'integer',
        'speed_xp_enabled' => 'boolean',
        'bonus_rules' => 'array',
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