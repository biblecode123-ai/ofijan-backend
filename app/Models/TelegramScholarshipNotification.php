<?php

namespace App\Models;

use App\Traits\DeltaSyncable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TelegramScholarshipNotification extends Model
{
    use HasFactory, SoftDeletes, DeltaSyncable;

    protected $fillable = [
        'scholarship_id',
        'scholarship_type_id',
        'notification_type',
        'message_template',
        'custom_message',
        'target_audience',
        'target_user_ids',
        'scheduled_at',
        'sent_at',
        'priority',
        'status',
        'sent_by',
        'include_scholarship_details',
        'include_deadline_info',
        'include_application_link',
        'metadata',
    ];

    protected $casts = [
        'target_user_ids' => 'array',
        'scheduled_at' => 'datetime',
        'sent_at' => 'datetime',
        'include_scholarship_details' => 'boolean',
        'include_deadline_info' => 'boolean',
        'include_application_link' => 'boolean',
        'metadata' => 'array',
        'deleted_at' => 'datetime',
    ];

    /**
     * Get the columns to sync for delta sync.
     * Only returns essential columns to minimize data transfer.
     */
    public function getSyncColumns(): array
    {
        return [
            'id',
            'scholarship_id',
            'student_id',
            'sent_at',
            'created_at',
            'updated_at',
        ];
    }

    public function scholarship()
    {
        return $this->belongsTo(Scholarship::class, 'scholarship_id');
    }

    public function scholarshipType()
    {
        return $this->belongsTo(ScholarshipType::class, 'scholarship_type_id');
    }

    public function sentBy()
    {
        return $this->belongsTo(User::class, 'sent_by');
    }
}
