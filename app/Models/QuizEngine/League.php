<?php

namespace App\Models\QuizEngine;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property int $tier_order
 * @property int $min_xp
 * @property string|null $icon
 * @property bool $is_active
 */
class League extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'tier_order',
        'min_xp',
        'icon',
        'is_active',
    ];

    protected $casts = [
        'tier_order' => 'integer',
        'min_xp' => 'integer',
        'is_active' => 'boolean',
    ];

    public function quizzes(): HasMany
    {
        return $this->hasMany(Quiz::class);
    }

    public function leaderboards(): HasMany
    {
        return $this->hasMany(LeagueLeaderboard::class);
    }

    public function memberships(): HasMany
    {
        return $this->hasMany(LeagueMembership::class);
    }

    /**
     * The league a student belongs to: the highest tier whose min_xp
     * threshold their lifetime XP satisfies.
     */
    public static function forStudent(User $student): ?self
    {
        $lifetimeXp = XpAward::where('user_id', $student->id)->sum('total_xp');

        return static::where('is_active', true)
            ->where('min_xp', '<=', $lifetimeXp)
            ->orderByDesc('tier_order')
            ->first();
    }
}
