<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentScholarshipPreference extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'scholarship_type_id',
        'preferred_amount_min',
        'preferred_amount_max',
        'preferred_currency',
        'preferred_deadline_range',
        'preferred_location',
        'preferred_study_field',
        'preferred_education_level',
        'notification_preferences',
        'application_reminder_enabled',
        'deadline_alert_enabled',
        'new_scholarship_alert_enabled',
        'auto_apply_enabled',
        'metadata',
    ];

    protected $casts = [
        'notification_preferences' => 'array',
        'application_reminder_enabled' => 'boolean',
        'deadline_alert_enabled' => 'boolean',
        'new_scholarship_alert_enabled' => 'boolean',
        'auto_apply_enabled' => 'boolean',
        'metadata' => 'array',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function scholarshipType()
    {
        return $this->belongsTo(ScholarshipType::class);
    }
}
