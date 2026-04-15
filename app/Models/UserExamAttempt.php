<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * User Exam Attempt Model
 * 
 * Tracks single-attempt-per-quiz enforcement
 * Each user can only attempt each quiz once
 */
class UserExamAttempt extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'exam_id',
        'attempted_at',
        'completed',
        'completed_at',
    ];

    protected $casts = [
        'attempted_at' => 'datetime',
        'completed_at' => 'datetime',
        'completed' => 'boolean',
    ];

    /**
     * Get the user that owns this attempt record
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the exam for this attempt record
     */
    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

    /**
     * Mark attempt as completed
     */
    public function markCompleted(): void
    {
        $this->update([
            'completed' => true,
            'completed_at' => now(),
        ]);
    }

    /**
     * Check if attempt is still in progress
     */
    public function isInProgress(): bool
    {
        return !$this->completed;
    }

    /**
     * Get time elapsed since attempt started (in seconds)
     */
    public function getTimeElapsed(): int
    {
        return now()->diffInSeconds($this->attempted_at);
    }

    /**
     * Check if time has expired (24 minutes = 1440 seconds)
     */
    public function hasTimeExpired(): bool
    {
        return $this->getTimeElapsed() >= 1440;
    }

    /**
     * Get remaining time (in seconds)
     */
    public function getRemainingTime(): int
    {
        $remaining = 1440 - $this->getTimeElapsed();
        return max(0, $remaining);
    }
}
