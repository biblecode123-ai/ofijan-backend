<?php

namespace App\Models\QuizEngine;

use App\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property string $id
 * @property string $title
 * @property string|null $description
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $published_at
 * @property \Illuminate\Support\Carbon|null $expires_at
 * @property int $duration_minutes
 * @property int $created_by
 * @property int|null $league_id
 * @property int|null $source_exam_id
 */
class Quiz extends Model
{
    use HasFactory, HasUuids;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_PUBLISHED = 'published';
    public const STATUS_EXPIRED = 'expired';
    public const STATUS_ARCHIVED = 'archived';

    protected $keyType = 'string';

    protected $table = 'quiz_engine_quizzes';

    protected $fillable = [
        'title',
        'description',
        'status',
        'published_at',
        'starts_at',
        'expires_at',
        'availability_hours',
        'duration_minutes',
        'created_by',
        'league_id',
        'source_exam_id',
    ];

    protected $with = ['league'];

    protected $casts = [
        'published_at' => 'datetime',
        'starts_at' => 'datetime',
        'expires_at' => 'datetime',
        'availability_hours' => 'integer',
        'duration_minutes' => 'integer',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function league(): BelongsTo
    {
        return $this->belongsTo(League::class);
    }

    /**
     * The exam this quiz was sourced from (design v2). Null for legacy
     * manually-assembled quizzes.
     */
    public function sourceExam(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Exam::class, 'source_exam_id');
    }

    public function xpAwards(): HasMany
    {
        return $this->hasMany(XpAward::class);
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(Attempt::class);
    }

    public function quizQuestions(): HasMany
    {
        return $this->hasMany(QuizQuestion::class);
    }

    public function questions()
    {
        return $this->belongsToMany(\App\Models\Question::class, 'quiz_engine_quiz_questions', 'quiz_id', 'question_id')
            ->withPivot('position', 'points')
            ->orderBy('quiz_engine_quiz_questions.position');
    }

    /**
     * Whether the quiz is currently live: published, within its availability
     * window (starts_at → expires_at), and not yet expired.
     */
    public function isAvailable(): bool
    {
        if ($this->status !== self::STATUS_PUBLISHED || $this->expires_at === null) {
            return false;
        }
        if ($this->starts_at !== null && now()->lessThan($this->starts_at)) {
            return false;
        }
        return now()->lessThan($this->expires_at);
    }

    public function isExpired(): bool
    {
        return $this->expires_at !== null && now()->greaterThanOrEqualTo($this->expires_at);
    }
}