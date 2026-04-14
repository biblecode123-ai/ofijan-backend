<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DailyQuiz extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'topic_id',
        'quiz_date',
        'number_of_questions',
        'created_by',
    ];

    protected $casts = [
        'quiz_date' => 'date',
        'number_of_questions' => 'integer',
    ];

    /**
     * Get the category that owns the quiz.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(ExamCategory::class, 'category_id');
    }

    /**
     * Get the topic that owns the quiz.
     */
    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class, 'topic_id');
    }

    /**
     * Get the user who created the quiz.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the questions for this quiz.
     */
    public function dailyQuizQuestions(): HasMany
    {
        return $this->hasMany(DailyQuizQuestion::class);
    }
}
