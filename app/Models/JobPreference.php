<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobPreference extends Model
{
    use HasFactory;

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
