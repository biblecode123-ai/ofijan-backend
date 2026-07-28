<?php

namespace App\Models\TutorMarketplace;

use App\Models\User;
use App\Models\TutorProfile;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $tutor_request_id
 * @property int $tutor_profile_id
 * @property int|null $recommended_by
 * @property float|null $distance_km
 * @property float|null $subject_match_score
 * @property float|null $grade_match_score
 * @property float|null $availability_match_score
 * @property float|null $rating_score
 * @property float|null $experience_score
 * @property float|null $hourly_rate_fit_score
 * @property float|null $overall_score
 * @property float|null $hourly_rate
 * @property float|null $tutor_rating
 * @property int|null $years_experience
 * @property bool $is_preferred_by_requester
 * @property bool $is_assigned
 * @property string|null $assigned_at
 * @property-read TutorRequest $request
 * @property-read TutorProfile $tutorProfile
 * @property-read User|null $recommender
 */
class TutorRecommendation extends Model
{
    protected $table = 'tutor_recommendations';

    protected $fillable = [
        'tutor_request_id',
        'tutor_profile_id',
        'recommended_by',
        'distance_km',
        'subject_match_score',
        'grade_match_score',
        'availability_match_score',
        'rating_score',
        'experience_score',
        'hourly_rate_fit_score',
        'overall_score',
        'hourly_rate',
        'tutor_rating',
        'years_experience',
        'is_preferred_by_requester',
        'is_assigned',
        'assigned_at',
    ];

    protected $casts = [
        'distance_km' => 'decimal:2',
        'subject_match_score' => 'decimal:2',
        'grade_match_score' => 'decimal:2',
        'availability_match_score' => 'decimal:2',
        'rating_score' => 'decimal:2',
        'experience_score' => 'decimal:2',
        'hourly_rate_fit_score' => 'decimal:2',
        'overall_score' => 'decimal:2',
        'hourly_rate' => 'decimal:2',
        'tutor_rating' => 'decimal:2',
        'years_experience' => 'integer',
        'is_preferred_by_requester' => 'boolean',
        'is_assigned' => 'boolean',
        'assigned_at' => 'datetime',
    ];

    public function request(): BelongsTo
    {
        return $this->belongsTo(TutorRequest::class, 'tutor_request_id');
    }

    public function tutorProfile(): BelongsTo
    {
        return $this->belongsTo(TutorProfile::class, 'tutor_profile_id');
    }

    public function recommender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recommended_by');
    }

    /**
     * Scope to get recommendations ordered by best match.
     */
    public function scopeBestMatch($query)
    {
        return $query->orderBy('overall_score', 'desc');
    }

    /**
     * Scope to get requester's preferred tutors.
     */
    public function scopePreferred($query)
    {
        return $query->where('is_preferred_by_requester', true);
    }
}
