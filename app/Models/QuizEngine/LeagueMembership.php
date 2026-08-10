<?php

namespace App\Models\QuizEngine;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A student's explicit league enrollment (quiz_engine_league_memberships).
 *
 * Presence on a league's XP/speed boards is: explicit memberships ∪ a legacy
 * bracket fallback for students with no memberships anywhere.
 */
class LeagueMembership extends Model
{
    protected $table = 'quiz_engine_league_memberships';

    protected $fillable = [
        'student_id',
        'league_id',
        'joined_at',
    ];

    protected $casts = [
        'joined_at' => 'datetime',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function league(): BelongsTo
    {
        return $this->belongsTo(League::class);
    }
}
