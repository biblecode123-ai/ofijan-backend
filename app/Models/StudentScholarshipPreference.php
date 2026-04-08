<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * App\Models\StudentScholarshipPreference
 *
 * @property int $id
 * @property int $student_id
 * @property int $scholarship_type_id
 * @property string|null $preferred_amount_min
 * @property string|null $preferred_amount_max
 * @property string $preferred_currency
 * @property string|null $preferred_deadline_range
 * @property string|null $preferred_location
 * @property string|null $preferred_study_field
 * @property string|null $preferred_education_level
 * @property array|null $notification_preferences
 * @property bool $application_reminder_enabled
 * @property bool $deadline_alert_enabled
 * @property bool $new_scholarship_alert_enabled
 * @property bool $auto_apply_enabled
 * @property array|null $metadata
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\ScholarshipType $scholarshipType
 * @property-read \App\Models\User $student
 * @method static \Illuminate\Database\Eloquent\Builder|StudentScholarshipPreference newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|StudentScholarshipPreference newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|StudentScholarshipPreference query()
 * @method static \Illuminate\Database\Eloquent\Builder|StudentScholarshipPreference whereApplicationReminderEnabled($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentScholarshipPreference whereAutoApplyEnabled($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentScholarshipPreference whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentScholarshipPreference whereDeadlineAlertEnabled($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentScholarshipPreference whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentScholarshipPreference whereMetadata($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentScholarshipPreference whereNewScholarshipAlertEnabled($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentScholarshipPreference whereNotificationPreferences($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentScholarshipPreference wherePreferredAmountMax($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentScholarshipPreference wherePreferredAmountMin($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentScholarshipPreference wherePreferredCurrency($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentScholarshipPreference wherePreferredDeadlineRange($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentScholarshipPreference wherePreferredEducationLevel($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentScholarshipPreference wherePreferredLocation($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentScholarshipPreference wherePreferredStudyField($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentScholarshipPreference whereScholarshipTypeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentScholarshipPreference whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentScholarshipPreference whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class StudentScholarshipPreference extends Model
{
    use HasFactory, SoftDeletes;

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
