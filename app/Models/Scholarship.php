<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
        'max_applicants',
        'image',
    ];

    protected $casts = [
        'deadline' => 'date',
        'is_active' => 'boolean',
        'amount' => 'decimal:2',
        'is_fully_funded' => 'boolean',
        'max_applicants' => 'integer',
    ];

    public function scholarshipType()
    {
        return $this->belongsTo(ScholarshipType::class, 'scholarship_type_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function telegramScholarshipNotifications()
    {
        return $this->hasMany(TelegramScholarshipNotification::class, 'scholarship_id');
    }

    /**
     * Get the images for this scholarship.
     */
    public function images()
    {
        return $this->hasMany(ScholarshipImage::class, 'scholarship_id')->orderBy('sort_order');
    }
}
