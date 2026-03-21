<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyQuizQuestion extends Model
{
    use HasFactory;
 
    public $timestamps = false;

    protected $fillable = [
        'daily_quiz_id',
        'question_id',
    ];

    public function dailyQuiz()
    {
        return $this->belongsTo(DailyQuiz::class, 'daily_quiz_id');
    }

    public function question()
    {
        return $this->belongsTo(Question::class, 'question_id');
    }
}
