<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * App\Models\DailyQuizAnswer
 *
 * @property int $id
 * @property int $daily_quiz_id
 * @property int $student_id
 * @property int $question_id
 * @property string|null $selected_option
 * @property int|null $selected_option_id
 * @property bool $is_correct
 * @property int|null $points
 * @property \Illuminate\Support\Carbon|null $answered_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\DailyQuiz $dailyQuiz
 * @property-read \App\Models\DailyQuizQuestion|null $dailyQuizQuestion
 * @property-read \App\Models\Question $question
 * @property-read \App\Models\QuestionOption|null $questionOption
 * @property-read \App\Models\DailyQuiz $quiz
 * @property-read \App\Models\User $student
 * @method static \Illuminate\Database\Eloquent\Builder|DailyQuizAnswer newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|DailyQuizAnswer newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|DailyQuizAnswer query()
 * @method static \Illuminate\Database\Eloquent\Builder|DailyQuizAnswer whereAnsweredAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DailyQuizAnswer whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DailyQuizAnswer whereDailyQuizId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DailyQuizAnswer whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DailyQuizAnswer whereIsCorrect($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DailyQuizAnswer wherePoints($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DailyQuizAnswer whereQuestionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DailyQuizAnswer whereSelectedOption($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DailyQuizAnswer whereSelectedOptionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DailyQuizAnswer whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|DailyQuizAnswer whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class DailyQuizAnswer extends Model
{
    use HasFactory, SoftDeletes;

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
