<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * App\Models\UserProfile
 *
 * @property int $id
 * @property int $user_id
 * @property string|null $cv_data
 * @property array|null $job_preferences
 * @property string|null $phone_number
 * @property string|null $telegram_link_code
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\User $user
 */
class UserProfile extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'cv_data',
        'job_preferences',
        'phone_number',
        'telegram_link_code',
    ];

    protected $casts = [
        'cv_data' => 'array',
        'job_preferences' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Get the user that owns the profile.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get CV data as array.
     */
    public function getCvDataAttribute($value)
    {
        return is_string($value) ? json_decode($value, true) : $value;
    }

    /**
     * Set CV data as JSON.
     */
    public function setCvDataAttribute($value)
    {
        $this->attributes['cv_data'] = is_array($value) ? json_encode($value) : $value;
    }

    /**
     * Get formatted phone number.
     */
    public function getFormattedPhoneAttribute()
    {
        $phone = $this->phone_number;
        if ($phone && strlen($phone) === 10) {
            return '(' . substr($phone, 0, 3) . ') ' . substr($phone, 3, 3) . '-' . substr($phone, 6);
        }
        return $phone;
    }

    /**
     * Get Telegram link URL.
     */
    public function getTelegramLinkAttribute()
    {
        if ($this->telegram_link_code) {
            return "https://t.me/your_bot?start=" . $this->telegram_link_code;
        }
        return null;
    }
}
