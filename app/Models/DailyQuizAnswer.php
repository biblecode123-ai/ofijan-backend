<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyQuizAnswer extends Model
{
    use HasFactory;

    protected $fillable = [
        'daily_quiz_id',
        'student_id',
        'question_id',
        'selected_option',
        'is_correct',
        'points',
        'answered_at',
    ];

    protected $casts = [
        'is_correct' => 'boolean',
        'points' => 'integer',
        'answered_at' => 'datetime',
    ];

    /**
     * Get the quiz associated with the answer.
     */
    public function dailyQuiz(): BelongsTo
    {
        return $this->belongsTo(DailyQuiz::class);
    }

    /**
     * Get the student who answered.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    /**
     * Get the question associated with the answer.
     */
    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }
}
