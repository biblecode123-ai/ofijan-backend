<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentAnswer extends Model
{
    use HasFactory;

    protected $fillable = [
        'attempt_id',
        'question_id',
        'selected_option',
        'selected_option_id',
        'answer_text',
        'is_correct',
        'points',
        'answered_at',
    ];

    protected $casts = [
        'is_correct' => 'boolean',
        'points' => 'integer',
        'answered_at' => 'datetime',
    ];

    public function attempt()
    {
        return $this->belongsTo(ExamAttempt::class, 'attempt_id');
    }

    public function question()
    {
        return $this->belongsTo(Question::class, 'question_id');
    }

    public function selectedOption()
    {
        return $this->belongsTo(QuestionOption::class, 'selected_option_id');
    }

    /**
     * Evaluate the answer correctness based on question type.
     *
     * @return bool
     */
    public function evaluate()
    {
        $question = $this->question;
        
        if (!$question) {
            return false;
        }

        // Handle multiple choice questions
        if ($question->question_type === 'multiple_choice' || $question->question_type === 'mcq') {
            if ($this->selected_option_id) {
                $correctOption = $question->options()->where('is_correct', true)->first();
                if ($correctOption && $correctOption->id == $this->selected_option_id) {
                    return true;
                }
            }
        }
        
        // Handle true/false questions
        if ($question->question_type === 'true_false') {
            $correctOption = $question->options()->where('is_correct', true)->first();
            if ($correctOption && $correctOption->id == $this->selected_option_id) {
                return true;
            }
        }
        
        // Handle fill-in-the-blank questions - compare answer text
        if ($question->question_type === 'blank') {
            if ($this->answer_text && $question->answer) {
                // Case-insensitive comparison, trim whitespace
                return strtolower(trim($this->answer_text)) === strtolower(trim($question->answer));
            }
        }
        
        // Handle matching questions - requires both options to match correctly
        if ($question->question_type === 'matching') {
            // Matching questions require manual evaluation
            // For now, return false - can be graded manually
            return false;
        }
        
        // Handle text/essay answers (requires manual evaluation, default to false)
        if ($question->question_type === 'text' || $question->question_type === 'essay') {
            // For essay questions, we'll need manual evaluation
            // For now, return false - can be graded manually
            return false;
        }

        return false;
    }

    /**
     * Calculate points earned for this answer.
     *
     * @return int
     */
    public function calculatePoints()
    {
        $question = $this->question;
        
        if (!$question) {
            return 0;
        }

        if ($this->is_correct) {
            return $question->points ?? 0;
        }

        return 0;
    }
}
