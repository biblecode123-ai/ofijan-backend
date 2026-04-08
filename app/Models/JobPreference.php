<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * App\Models\JobPreference
 *
 * @property int $id
 * @property int $user_id
 * @property string|null $position
 * @property string|null $department
 * @property string|null $min_salary
 * @property string|null $location
 * @property array|null $categories
 * @property array|null $skills
 * @property string|null $telegram_id
 * @property bool $telegram_notifications
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder|JobPreference newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|JobPreference newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|JobPreference query()
 * @method static \Illuminate\Database\Eloquent\Builder|JobPreference whereCategories($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JobPreference whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JobPreference whereDepartment($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JobPreference whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JobPreference whereLocation($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JobPreference whereMinSalary($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JobPreference wherePosition($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JobPreference whereSkills($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JobPreference whereTelegramId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JobPreference whereTelegramNotifications($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JobPreference whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JobPreference whereUserId($value)
 * @mixin \Eloquent
 */
class JobPreference extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'position',
        'department',
        'min_salary',
        'location',
        'categories',
        'skills',
        'telegram_id',
        'telegram_notifications',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'categories' => 'array',
        'skills' => 'array',
        'telegram_notifications' => 'boolean',
        'min_salary' => 'decimal:2',
    ];

    /**
     * Get the user that owns the job preference.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
