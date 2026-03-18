<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyQuizAnswer extends Model
{
    use HasFactory;

    protected $fillable = [
        'daily_quiz_id',
        'student_id',
        'question_id',
        'selected_option',
        'selected_option_id',
        'is_correct',
        'points',
        'answered_at',
    ];

    protected $casts = [
        'is_correct' => 'boolean',
        'points' => 'integer',
        'answered_at' => 'datetime',
    ];

    public $timestamps = true;

    public function quiz()
    {
        return $this->belongsTo(DailyQuiz::class, 'daily_quiz_id');
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function question()
    {
        return $this->belongsTo(Question::class, 'question_id');
    }

    /**
     * Get the daily quiz (alias for quiz relationship).
     */
    public function dailyQuiz()
    {
        return $this->belongsTo(DailyQuiz::class, 'daily_quiz_id');
    }

    /**
     * Get the daily quiz question through question_id.
     */
    public function dailyQuizQuestion()
    {
        return $this->hasOne(DailyQuizQuestion::class, 'question_id', 'question_id');
    }

    /**
     * Get the selected question option.
     */
    public function questionOption()
    {
        return $this->belongsTo(QuestionOption::class, 'selected_option_id');
    }
}
