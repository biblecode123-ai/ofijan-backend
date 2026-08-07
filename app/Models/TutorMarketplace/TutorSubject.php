<?php

namespace App\Models\TutorMarketplace;

use App\Models\TutorProfile;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $tutor_profile_id
 * @property string $subject_name
 * @property array|null $grade_levels
 * @property string|null $region
 * @property bool $is_active
 * @property-read TutorProfile $tutorProfile
 */
class TutorSubject extends Model
{
    protected $table = 'tutor_subjects';

    protected $fillable = [
        'tutor_profile_id',
        'subject_name',
        'grade_levels',
        'region',
        'is_active',
    ];

    protected $casts = [
        'grade_levels' => 'array',
        'is_active' => 'boolean',
    ];

    public function tutorProfile(): BelongsTo
    {
        return $this->belongsTo(TutorProfile::class, 'tutor_profile_id');
    }
}
