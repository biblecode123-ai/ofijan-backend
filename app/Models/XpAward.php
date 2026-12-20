<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * XP ledger entry — every XP award has a source and an idempotency key.
 *
 * Sources:
 *  - QUESTION_CORRECT  (amount = the question's point value, from the DB)
 *  - STREAK_MILESTONE  (amount = the milestone's reward_xp)
 *
 * The unique idempotency_key prevents duplicate awards (double submission,
 * replay, scheduler racing the student's own submit).
 */
class XpAward extends Model
{
    use HasFactory;

    public const SOURCE_QUESTION_CORRECT = 'QUESTION_CORRECT';
    public const SOURCE_STREAK_MILESTONE = 'STREAK_MILESTONE';
    public const SOURCE_QUIZ_COMPLETED = 'QUIZ_COMPLETED';
    public const SOURCE_SPEED_BONUS = 'SPEED_BONUS';
    public const SOURCE_PERFECT_SCORE = 'PERFECT_SCORE';
    public const SOURCE_ANSWER_STREAK = 'ANSWER_STREAK';

    /** Per-quiz bonus sources, in the order the result page lists them. */
    public const QUIZ_BONUS_SOURCES = [
        self::SOURCE_QUIZ_COMPLETED,
        self::SOURCE_ANSWER_STREAK,
        self::SOURCE_SPEED_BONUS,
        self::SOURCE_PERFECT_SCORE,
    ];

    protected $fillable = [
        'user_id',
        'source_type',
        'source_id',
        'xp_amount',
        'description',
        'exam_id',
        'standalone_quiz_id',
        'league_id',
        'idempotency_key',
    ];

    protected $casts = [
        'xp_amount' => 'integer',
        'source_id' => 'integer',
        'exam_id' => 'integer',
        'standalone_quiz_id' => 'integer',
        'league_id' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    public function league(): BelongsTo
    {
        return $this->belongsTo(League::class);
    }
}
