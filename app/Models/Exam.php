<?php

namespace App\Models;

use App\Traits\DeltaSyncable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\Exam
 *
 * @property int $id
 * @property string $exam_title
 * @property string|null $description
 * @property string|null $password
 * @property int $category_id
 * @property bool $is_active
 * @property bool $is_daily_quiz
 * @property \Illuminate\Support\Carbon|null $quiz_date
 * @property int $total_time
 * @property int $created_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\ExamCategory $category
 * @property-read \App\Models\User $createdBy
 * @property-read \App\Models\User $creator
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ExamAttempt> $examAttempts
 * @property-read int|null $exam_attempts_count
 * @property-read string $exam_type_label
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Question> $questions
 * @property-read int|null $questions_count
 *
 * @method static \Illuminate\Database\Eloquent\Builder|Exam active()
 * @method static \Illuminate\Database\Eloquent\Builder|Exam dailyQuiz()
 * @method static \Database\Factories\ExamFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|Exam inactive()
 * @method static \Illuminate\Database\Eloquent\Builder|Exam newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Exam newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Exam onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Exam query()
 * @method static \Illuminate\Database\Eloquent\Builder|Exam since(\Carbon\Carbon $lastSyncTime)
 * @method static \Illuminate\Database\Eloquent\Builder|Exam whereCategoryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Exam whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Exam whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Exam whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Exam whereExamTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Exam whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Exam whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Exam whereIsDailyQuiz($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Exam wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Exam whereQuizDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Exam whereTotalTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Exam whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Exam withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Exam withoutTrashed()
 *
 * @mixin \Eloquent
 */
class Exam extends Model
{
    use HasFactory, DeltaSyncable;

    protected $fillable = [
        'exam_title',
        'academic_year',
        'description',
        'category_id',
        'department_id',
        'course_id',
        'password',
        'total_time',
        'passing_percentage',
        'created_by',
        'is_active',
        'is_daily_quiz',
        'quiz_date',
        'is_premium',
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
     * Quiz System: All exams are premium-only with 24-minute time limit
     */
    protected $attributes = [
        'is_active' => true,
        'is_premium' => true,  // All quizzes are premium-only
        'total_time' => 1440,  // 24 minutes in seconds
    ];

    /**
     * Get the columns to sync for delta sync.
     * Only returns essential columns to minimize data transfer.
     */
    /**
     * Quiz System: Scope for premium-only exams
     */
    public function scopePremiumOnly($query)
    {
        return $query->where('is_premium', true);
    }

    /**
     * Quiz System: Scope for quiz category exams
     */
    public function scopeQuizCategory($query)
    {
        return $query->whereHas('category', function ($q) {
            $q->whereIn('slug', ['daily-quiz', 'weekly-quiz', 'monthly-quiz']);
        });
    }

    /**
     * Quiz System: Check if user has already attempted this quiz
     */
    public function hasUserAttempted(int $userId): bool
    {
        return UserExamAttempt::where('user_id', $userId)
            ->where('exam_id', $this->id)
            ->exists();
    }

    /**
     * Quiz System: Get user's attempt for this quiz
     */
    public function getUserAttempt(int $userId): ?UserExamAttempt
    {
        return UserExamAttempt::where('user_id', $userId)
            ->where('exam_id', $this->id)
            ->first();
    }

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
        return $this->belongsTo(ExamCategory::class, 'category_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Alias for createdBy relationship for backward compatibility
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function questions()
    {
        return $this->belongsToMany(Question::class, 'exam_questions', 'exam_id', 'question_id')
            ->withPivot('order_number', 'points')
            ->orderByPivot('order_number');
    }

    /**
     * Legacy relationship for questions linked via exam_id column in questions table.
     * This ensures we don't lose data from seeders that haven't been migrated to the pivot table yet.
     */
    public function questionsLegacy()
    {
        return $this->hasMany(Question::class, 'exam_id');
    }

    /**
     * Get the total question count from both the pivot table and legacy column.
     * This provides a resilient count for the frontend.
     */
    public function getTotalQuestionsCountAttribute(): int
    {
        // Use loaded counts if available (performance optimization)
        $pivotCount = $this->questions_count ?? $this->questions()->count();
        $legacyCount = $this->questions_legacy_count ?? $this->questionsLegacy()->count();
        
        return max($pivotCount, $legacyCount);
    }

    /**
     * Get the shuffle settings for this exam.
     */
    public function shuffleSettings()
    {
        return $this->hasOne(ExamShuffleSettings::class, 'exam_id');
    }

    /**
     * Get the question shuffle rules for this exam.
     */
    public function questionShuffleRules()
    {
        return $this->hasMany(QuestionShuffleRule::class, 'exam_id');
    }

    public function examAttempts()
    {
        return $this->hasMany(ExamAttempt::class, 'exam_id');
    }

    /**
     * Get all of the exam's instructions.
     */
    public function instructions()
    {
        return $this->morphMany(Instruction::class, 'context');
    }

    /**
     * Get the question groups for this exam.
     */
    public function questionGroups()
    {
        return $this->hasMany(QuestionGroup::class);
    }

    public function userExams()
    {
        return $this->hasMany(UserExam::class, 'exam_id');
    }

    public function questionStats()
    {
        return $this->hasMany(QuestionStat::class, 'exam_id');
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
        return $this->questions()->count() > 0;
    }

    /**
     * Get available questions for daily quiz import.
     */
    public function getQuestionsForDailyQuiz()
    {
        return $this->questions()
            ->with(['questionOptions', 'topic'])
            ->get();
    }

    /**
     * Check if this exam is a time-limited quiz
     */
    public function isTimeLimitedQuiz(): bool
    {
        return $this->category && $this->category->isTimeLimitedQuiz();
    }

    /**
     * Get the effective time limit for this exam
     */
    public function getEffectiveTimeLimit(): ?int
    {
        // If exam has its own time limit, use it
        if ($this->total_time) {
            return $this->total_time;
        }

        // Otherwise use category time limit if available
        if ($this->category && $this->category->time_limit_minutes) {
            return $this->category->time_limit_minutes;
        }

        return null;
    }

    /**
     * Check if this exam has countdown enabled
     */
    public function hasCountdownEnabled(): bool
    {
        return $this->category && $this->category->hasCountdownEnabled();
    }

    /**
     * Get remaining time for this exam's countdown
     */
    public function getRemainingTimeSeconds(): ?int
    {
        if (! $this->hasCountdownEnabled()) {
            return null;
        }

        $categoryEndTime = $this->category->getNextEndTime();

        return $categoryEndTime ? $categoryEndTime->diffInSeconds(now()) : null;
    }

    /**
     * Check if the exam time has expired
     */
    public function isTimeExpired(): bool
    {
        $remainingTime = $this->getRemainingTimeSeconds();

        return $remainingTime !== null && $remainingTime <= 0;
    }
}
