<?php

namespace App\Models;

use App\Traits\DeltaSyncable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Exam extends Model
{
    use HasFactory, SoftDeletes, DeltaSyncable;

    protected $fillable = [
        'exam_title',
        'category_id',
        'password',
        'total_time',
        'created_by',
        'is_active',
        'is_daily_quiz',
        'quiz_date',
    ];

    protected $casts = [
        'total_time' => 'integer',
        'deleted_at' => 'datetime',
        'is_active' => 'boolean',
        'is_daily_quiz' => 'boolean',
        'quiz_date' => 'date',
    ];

    protected $hidden = [
        'password',
    ];

    /**
     * The attributes that should be default values.
     */
    protected $attributes = [
        'is_active' => true,
    ];

    /**
     * Get the columns to sync for delta sync.
     * Only returns essential columns to minimize data transfer.
     */
    public function getSyncColumns(): array
    {
        return [
            'id',
            'exam_title',
            'category_id',
            'total_time',
            'created_by',
            'created_at',
            'updated_at',
        ];
    }

    public function category()
    {
        return $this->belongsTo(ExamCategory::class , 'category_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class , 'created_by');
    }

    /**
     * Alias for createdBy relationship for backward compatibility
     */
    public function creator()
    {
        return $this->belongsTo(User::class , 'created_by');
    }

    public function examQuestions()
    {
        return $this->hasMany(ExamQuestion::class , 'exam_id');
    }

    public function examAttempts()
    {
        return $this->hasMany(ExamAttempt::class , 'exam_id');
    }

    /**
     * Check if this exam is a daily quiz exam.
     * Identified by category slug = 'daily-quiz' or 'quiz'
     */
    public function isDailyQuiz(): bool
    {
        return $this->category && in_array($this->category->slug, ['daily-quiz', 'quiz']);
    }

    /**
     * Check if this exam is a gaming mode exam.
     * Identified by category slug = 'gaming'
     */
    public function isGaming(): bool
    {
        return $this->category && $this->category->slug === 'gaming';
    }

    /**
     * Scope to filter only daily quiz exams (by category slug).
     */
    public function scopeDailyQuiz($query)
    {
        return $query->whereHas('category', function ($q) {
            $q->whereIn('slug', ['daily-quiz', 'quiz']);
        });
    }

    /**
     * Scope to filter only active exams.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to filter inactive exams (for admin).
     */
    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    /**
     * Get the display label for the exam category.
     */
    public function getExamTypeLabelAttribute(): string
    {
        return $this->category ? $this->category->name : 'Unknown';
    }

    /**
     * Check if this exam has questions attached.
     */
    public function hasQuestions(): bool
    {
        return $this->examQuestions()->count() > 0;
    }

    /**
     * Get available questions for daily quiz import.
     */
    public function getQuestionsForDailyQuiz()
    {
        return $this->examQuestions()
            ->with(['question.questionOptions', 'question.topic'])
            ->get()
            ->pluck('question');
    }

    /**
     * Create a daily quiz from this exam.
     */
    public function createDailyQuiz($quizDate, $createdBy, $totalTime = null)
    {
        $dailyQuiz = \App\Models\DailyQuiz::create([
            'category_id' => $this->category_id,
            'quiz_date' => $quizDate,
            'number_of_questions' => $this->examQuestions()->count(),
            'total_time' => $totalTime ?? $this->total_time,
            'source_type' => 'exam',
            'source_id' => $this->id,
            'is_published' => false,
            'created_by' => $createdBy,
        ]);

        // Copy questions to daily quiz
        $order = 1;
        foreach ($this->examQuestions as $examQuestion) {
            \App\Models\DailyQuizQuestion::create([
                'daily_quiz_id' => $dailyQuiz->id,
                'question_id' => $examQuestion->question_id,
                'order_number' => $order++,
            ]);
        }

        return $dailyQuiz;
    }
}
