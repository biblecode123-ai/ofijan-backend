<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudyPlanNotificationPreference extends Model
{
    protected $fillable = [
        'user_id',
        'in_app_enabled',
        'reminders_enabled',
        'missed_task_enabled',
        'reminder_lead_minutes',
        'quiet_hours_start',
        'quiet_hours_end',
    ];

    protected $casts = [
        'in_app_enabled' => 'boolean',
        'reminders_enabled' => 'boolean',
        'missed_task_enabled' => 'boolean',
        'reminder_lead_minutes' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
