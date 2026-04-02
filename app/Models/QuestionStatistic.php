<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuestionStatistic extends Model
{
    use HasFactory;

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
