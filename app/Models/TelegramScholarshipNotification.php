<?php

namespace App\Models;

use App\Traits\DeltaSyncable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * App\Models\TelegramScholarshipNotification
 *
 * @property int $id
 * @property int $scholarship_id
 * @property int|null $scholarship_type_id
 * @property string $notification_type
 * @property string $message_template
 * @property string|null $custom_message
 * @property string $target_audience
 * @property array|null $target_user_ids
 * @property \Illuminate\Support\Carbon|null $scheduled_at
 * @property \Illuminate\Support\Carbon|null $sent_at
 * @property string $priority
 * @property string $status
 * @property int $sent_by
 * @property bool $include_scholarship_details
 * @property bool $include_deadline_info
 * @property bool $include_application_link
 * @property array|null $metadata
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\Scholarship $scholarship
 * @property-read \App\Models\ScholarshipType|null $scholarshipType
 * @property-read \App\Models\User $sentBy
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification query()
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification since(\Carbon\Carbon $lastSyncTime)
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification whereCustomMessage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification whereIncludeApplicationLink($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification whereIncludeDeadlineInfo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification whereIncludeScholarshipDetails($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification whereMessageTemplate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification whereMetadata($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification whereNotificationType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification wherePriority($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification whereScheduledAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification whereScholarshipId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification whereScholarshipTypeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification whereSentAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification whereSentBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification whereTargetAudience($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification whereTargetUserIds($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|TelegramScholarshipNotification withoutTrashed()
 * @mixin \Eloquent
 */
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
