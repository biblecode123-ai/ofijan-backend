<?php

namespace App\Models\TutorMarketplace;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property string $requester_full_name
 * @property string $requester_phone
 * @property string|null $requester_email
 * @property string $subject
 * @property string $grade_level
 * @property string $learning_goal
 * @property string|null $learning_goal_other
 * @property string $teaching_mode
 * @property float|null $gps_latitude
 * @property float|null $gps_longitude
 * @property string|null $country
 * @property string|null $region
 * @property string|null $city
 * @property string|null $area
 * @property string|null $address
 * @property array|null $preferred_days
 * @property string|null $preferred_start_time
 * @property string|null $preferred_end_time
 * @property int|null $hours_per_week
 * @property float|null $min_budget_hour
 * @property float|null $max_budget_hour
 * @property string|null $additional_notes
 * @property string $status
 * @property string|null $admin_notes
 * @property-read \Illuminate\Database\Eloquent\Collection|TutorRecommendation[] $recommendations
 * @property-read \Illuminate\Database\Eloquent\Collection|TutorAssignment[] $assignments
 * @property-read TutorAssignment|null $activeAssignment
 */
class TutorRequest extends Model
{
    use SoftDeletes;

    protected $table = 'tutor_requests';

    protected $fillable = [
        'requester_full_name',
        'requester_phone',
        'requester_email',
        'subject',
        'grade_level',
        'learning_goal',
        'learning_goal_other',
        'teaching_mode',
        'gps_latitude',
        'gps_longitude',
        'country',
        'region',
        'city',
        'area',
        'address',
        'preferred_days',
        'preferred_start_time',
        'preferred_end_time',
        'hours_per_week',
        'min_budget_hour',
        'max_budget_hour',
        'additional_notes',
        'status',
        'admin_notes',
    ];

    protected $casts = [
        'preferred_days' => 'array',
        'gps_latitude' => 'decimal:8',
        'gps_longitude' => 'decimal:8',
        'hours_per_week' => 'integer',
        'min_budget_hour' => 'decimal:2',
        'max_budget_hour' => 'decimal:2',
    ];

    public function recommendations(): HasMany
    {
        return $this->hasMany(TutorRecommendation::class, 'tutor_request_id');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(TutorAssignment::class, 'tutor_request_id');
    }

    public function activeAssignment(): HasOne
    {
        return $this->hasOne(TutorAssignment::class, 'tutor_request_id')
            ->where('status', 'active');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeMatched($query)
    {
        return $query->where('status', 'matched');
    }

    public function scopeAssigned($query)
    {
        return $query->where('status', 'assigned');
    }

    public function scopeBySubject($query, string $subject)
    {
        return $query->where('subject', $subject);
    }

    public function scopeByMode($query, string $mode)
    {
        return $query->where('teaching_mode', $mode);
    }
}
