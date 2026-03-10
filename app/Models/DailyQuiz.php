<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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

    public function category()
    {
        return $this->belongsTo(ExamCategory::class, 'category_id');
    }

    public function topic()
    {
        return $this->belongsTo(Topic::class, 'topic_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function dailyQuizQuestions()
    {
        return $this->hasMany(DailyQuizQuestion::class, 'daily_quiz_id');
    }

    public function dailyQuizAnswers()
    {
        return $this->hasMany(DailyQuizAnswer::class, 'daily_quiz_id');
    }
}
