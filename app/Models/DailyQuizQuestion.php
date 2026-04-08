<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * App\Models\DailyQuizQuestion
 *
 * @property int $id
 * @property int $daily_quiz_id
 * @property int $question_id
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\DailyQuiz $dailyQuiz
 * @property-read \App\Models\Question $question
 * @method static \Illuminate\Database\Eloquent\Builder|DailyQuizQuestion newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|DailyQuizQuestion newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|DailyQuizQuestion query()
 * @method static \Illuminate\Database\Eloquent\Builder|DailyQuizQuestion whereDailyQuizId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DailyQuizQuestion whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DailyQuizQuestion whereQuestionId($value)
 * @mixin \Eloquent
 */
class DailyQuizQuestion extends Model
{
    use HasFactory, SoftDeletes;
 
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
