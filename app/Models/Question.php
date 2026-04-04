<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;

    protected $fillable = [
        'question_text',
        'question_image',
        'question_type',
        'exam_id',
        'topic_id',
        'order_number',
        'answer',
        'explanation',
        'points',
        'created_by',
        'approved',
    ];

    protected $casts = [
        'approved' => 'boolean',
        'question_text' => 'encrypted',
        'answer' => 'encrypted',
        'explanation' => 'encrypted',
    ];

    public function topic()
    {
        return $this->belongsTo(Topic::class, 'topic_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Alias for createdBy relationship for backward compatibility.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function options()
    {
        return $this->hasMany(QuestionOption::class, 'question_id');
    }

    /**
     * Alias for options relationship for backward compatibility.
     */
    public function questionOptions()
    {
        return $this->hasMany(QuestionOption::class, 'question_id');
    }

    public function exam()
    {
        return $this->belongsTo(Exam::class, 'exam_id');
    }

    public function studentAnswers()
    {
        return $this->hasMany(StudentAnswer::class, 'question_id');
    }

    /**
     * Get the images for this question.
     */
    public function images()
    {
        return $this->hasMany(QuestionImage::class, 'question_id');
    }

    /**
     * Get the essay answer for this question.
     */
    public function essayAnswer()
    {
        return $this->hasOne(EssayAnswer::class, 'question_id');
    }

    /**
     * Get the blank answer for this question.
     */
    public function blankAnswer()
    {
        return $this->hasOne(BlankAnswer::class, 'question_id');
    }

    /**
     * Get the matching pairs for this question.
     */
    public function matchingPairs()
    {
        return $this->hasMany(MatchingPair::class, 'question_id');
    }
}
