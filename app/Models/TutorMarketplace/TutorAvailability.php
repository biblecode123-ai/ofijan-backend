<?php

namespace App\Models\TutorMarketplace;

use App\Models\TutorProfile;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $tutor_profile_id
 * @property string $day
 * @property string $start_time
 * @property string $end_time
 * @property bool $is_active
 * @property-read TutorProfile $tutorProfile
 */
class TutorAvailability extends Model
{
    protected $table = 'tutor_availability';

    protected $fillable = [
        'tutor_profile_id',
        'day',
        'start_time',
        'end_time',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function tutorProfile(): BelongsTo
    {
        return $this->belongsTo(TutorProfile::class, 'tutor_profile_id');
    }
}
