<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\ScholarshipType;
use App\Models\User;
use App\Models\TelegramScholarshipNotification;
use App\Models\ScholarshipImage;

class Scholarship extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'study_field',
        'country',
        'target_countries',
        'deadline',
        'application_link',
        'scholarship_type_id',
        'created_by',
        'is_active',
        'requirements',
        'benefits',
        'amount',
        'currency',
        'status',
        'contact_email',
        'contact_phone',
        'education_level',
        'is_fully_funded',
        'image',
        'telegram_sent_at',
    ];

    protected $casts = [
        'deadline' => 'date',
        'is_active' => 'boolean',
        'amount' => 'decimal:2',
        'is_fully_funded' => 'boolean',
        'telegram_sent_at' => 'datetime',
    ];

    public function scholarshipType(): BelongsTo
    {
        return $this->belongsTo(ScholarshipType::class, 'scholarship_type_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function telegramScholarshipNotifications(): HasMany
    {
        return $this->hasMany(TelegramScholarshipNotification::class, 'scholarship_id');
    }

    /**
     * Get the images for this scholarship.
     */
    public function images(): HasMany
    {
        return $this->hasMany(ScholarshipImage::class, 'scholarship_id')->orderBy('sort_order');
    }
}
