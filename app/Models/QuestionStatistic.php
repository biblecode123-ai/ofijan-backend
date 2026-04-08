<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * App\Models\QuestionStatistic
 *
 * @property int $id
 * @property int $exam_id
 * @property int $question_id
 * @property int $total_attempts
 * @property int $correct_answers
 * @property int $wrong_answers
 * @property int $skipped_answers
 * @property int $unique_users_count
 * @property string $difficulty_index
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\Exam $exam
 * @property-read string $difficulty_classification
 * @property-read \App\Models\Question $question
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionStatistic newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionStatistic newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionStatistic query()
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionStatistic whereCorrectAnswers($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionStatistic whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionStatistic whereDifficultyIndex($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionStatistic whereExamId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionStatistic whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionStatistic whereQuestionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionStatistic whereSkippedAnswers($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionStatistic whereTotalAttempts($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionStatistic whereUniqueUsersCount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionStatistic whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|QuestionStatistic whereWrongAnswers($value)
 * @mixin \Eloquent
 */
class QuestionStatistic extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'exam_id',
        'question_id',
        'total_attempts',
        'correct_answers',
        'wrong_answers',
        'skipped_answers',
        'unique_users_count',
        'difficulty_index',
    ];

    protected $casts = [
        'total_attempts' => 'integer',
        'correct_answers' => 'integer',
        'wrong_answers' => 'integer',
        'skipped_answers' => 'integer',
        'unique_users_count' => 'integer',
        'difficulty_index' => 'decimal:4',
    ];

    public function exam()
    {
        return $this->belongsTo(Exam::class, 'exam_id');
    }

    public function question()
    {
        return $this->belongsTo(Question::class, 'question_id');
    }

    /**
     * Get the difficulty classification based on difficulty index.
     *
     * @return string
     */
    public function getDifficultyClassificationAttribute()
    {
        $index = $this->difficulty_index;

        if ($index >= 0.80) {
            return 'very easy';
        } elseif ($index >= 0.60) {
            return 'easy';
        } elseif ($index >= 0.40) {
            return 'medium';
        } elseif ($index >= 0.20) {
            return 'difficult';
        } else {
            return 'very difficult';
        }
    }

    /**
     * Update statistics after an exam submission.
     *
     * @param  bool  $isCorrect
     * @param  bool  $isSkipped
     * @return void
     */
    public function recordAnswer($isCorrect = false, $isSkipped = false)
    {
        $this->total_attempts += 1;

        if ($isSkipped) {
            $this->skipped_answers += 1;
        } elseif ($isCorrect) {
            $this->correct_answers += 1;
        } else {
            $this->wrong_answers += 1;
        }

        // Recalculate difficulty index
        if ($this->total_attempts > 0) {
            $this->difficulty_index = $this->correct_answers / $this->total_attempts;
        }

        $this->save();
    }
}
