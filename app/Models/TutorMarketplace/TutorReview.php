<?php

namespace App\Models\TutorMarketplace;

use App\Models\TutorProfile;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property int $tutor_profile_id
 * @property int|null $tutor_assignment_id
 * @property string|null $reviewer_name
 * @property string|null $reviewer_email
 * @property int $rating
 * @property string|null $comment
 * @property bool $is_approved
 * @property-read TutorProfile $tutorProfile
 * @property-read TutorAssignment|null $assignment
 */
class TutorReview extends Model
{
    use SoftDeletes;

    protected $table = 'tutor_reviews';

    protected $fillable = [
        'tutor_profile_id',
        'tutor_assignment_id',
        'reviewer_name',
        'reviewer_email',
        'rating',
        'comment',
        'is_approved',
    ];

    protected $casts = [
        'rating' => 'integer',
        'is_approved' => 'boolean',
    ];

    public function tutorProfile(): BelongsTo
    {
        return $this->belongsTo(TutorProfile::class, 'tutor_profile_id');
    }

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(TutorAssignment::class, 'tutor_assignment_id');
    }
}
