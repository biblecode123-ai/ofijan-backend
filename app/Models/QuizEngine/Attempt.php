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
 * @property string $quiz_id
 * @property int $student_id
 * @property \Illuminate\Support\Carbon $started_at
 * @property \Illuminate\Support\Carbon $expires_at
 * @property \Illuminate\Support\Carbon|null $submitted_at
 * @property string $status
 * @property float|null $score
 * @property float|null $percentage
 * @property int|null $total_questions
 */
class Attempt extends Model
{
    use HasFactory, HasUuids;

    public const STATUS_IN_PROGRESS = 'in_progress';
    public const STATUS_SUBMITTED = 'submitted';
    public const STATUS_EXPIRED = 'expired';

    protected $keyType = 'string';

    protected $table = 'quiz_engine_attempts';

    protected $fillable = [
        'quiz_id',
        'student_id',
        'started_at',
        'expires_at',
        'submitted_at',
        'status',
        'score',
        'percentage',
        'total_questions',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'expires_at' => 'datetime',
        'submitted_at' => 'datetime',
        'score' => 'float',
        'percentage' => 'float',
        'total_questions' => 'integer',
    ];

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(Answer::class);
    }

    public function attemptQuestions(): HasMany
    {
        return $this->hasMany(AttemptQuestion::class);
    }

    public function isInProgress(): bool
    {
        return $this->status === self::STATUS_IN_PROGRESS && now()->lessThan($this->expires_at);
    }

    public function hasExpired(): bool
    {
        return $this->expires_at !== null && now()->greaterThanOrEqualTo($this->expires_at);
    }

    public function remainingSeconds(): int
    {
        return max(0, (int) $this->expires_at->diffInSeconds(now()));
    }
}