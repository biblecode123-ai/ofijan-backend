<?php

namespace App\Models\QuizEngine;

use App\Models\Question;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * The persisted snapshot of questions (and their order) for a single attempt.
 * Guarantees the same question set is returned on every GET attempt.
 */
class AttemptQuestion extends Model
{
    protected $table = 'quiz_engine_attempt_questions';

    protected $fillable = ['attempt_id', 'question_id', 'position'];

    public function attempt(): BelongsTo
    {
        return $this->belongsTo(Attempt::class);
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }
}