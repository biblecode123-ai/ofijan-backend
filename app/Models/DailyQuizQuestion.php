<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyQuizQuestion extends Model
{
    use HasFactory;

    public $timestamps = false; // Based on migration

    protected $fillable = [
        'daily_quiz_id',
        'question_id',
    ];

    /**
     * Get the quiz that owns the question.
     */
    public function dailyQuiz(): BelongsTo
    {
        return $this->belongsTo(DailyQuiz::class);
    }

    /**
     * Get the question data.
     */
    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }
}
