<?php

namespace App\Models\TutorMarketplace;

use App\Models\User;
use App\Models\TutorProfile;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property int $user_id
 * @property string $status
 * @property string $full_name
 * @property string $phone
 * @property string $email
 * @property string|null $gender
 * @property string|null $date_of_birth
 * @property string|null $university
 * @property string|null $education_level
 * @property string|null $field_of_study
 * @property int|null $graduation_year
 * @property array|null $subjects
 * @property array|null $grade_levels
 * @property string $teaching_mode
 * @property float|null $gps_latitude
 * @property float|null $gps_longitude
 * @property string|null $country
 * @property string|null $region
 * @property string|null $city
 * @property string|null $area
 * @property int|null $travel_radius_km
 * @property array|null $availability
 * @property float|null $hourly_rate
 * @property string $currency
 * @property int $min_session_duration_minutes
 * @property string|null $admin_notes
 * @property int|null $reviewed_by
 * @property string|null $reviewed_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read User $user
 * @property-read User|null $reviewer
 * @property-read TutorProfile|null $tutorProfile
 * @property-read \Illuminate\Database\Eloquent\Collection $documents
 */
class TutorApplication extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'status',
        'full_name',
        'phone',
        'email',
        'gender',
        'date_of_birth',
        'university',
        'education_level',
        'field_of_study',
        'graduation_year',
        'subjects',
        'grade_levels',
        'teaching_mode',
        'gps_latitude',
        'gps_longitude',
        'country',
        'region',
        'city',
        'area',
        'travel_radius_km',
        'availability',
        'hourly_rate',
        'currency',
        'min_session_duration_minutes',
        'admin_notes',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'subjects' => 'array',
        'grade_levels' => 'array',
        'availability' => 'array',
        'gps_latitude' => 'decimal:8',
        'gps_longitude' => 'decimal:8',
        'hourly_rate' => 'decimal:2',
        'min_session_duration_minutes' => 'integer',
        'travel_radius_km' => 'integer',
        'graduation_year' => 'integer',
        'reviewed_at' => 'datetime',
        'date_of_birth' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function tutorProfile()
    {
        return $this->hasOne(TutorProfile::class, 'tutor_application_id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(TutorDocument::class, 'tutor_application_id');
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }
}
