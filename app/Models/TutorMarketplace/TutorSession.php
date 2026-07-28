<?php

namespace App\Models\TutorMarketplace;

use App\Models\User;
use App\Models\TutorProfile;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property int $tutor_assignment_id
 * @property int $tutor_profile_id
 * @property int|null $user_id
 * @property string $scheduled_at
 * @property string|null $started_at
 * @property string|null $ended_at
 * @property int|null $duration_minutes
 * @property string $mode
 * @property string|null $location
 * @property string $status
 * @property string|null $notes
 * @property string|null $cancellation_reason
 * @property-read TutorAssignment $assignment
 * @property-read TutorProfile $tutorProfile
 * @property-read User|null $user
 */
class TutorSession extends Model
{
    use SoftDeletes;

    protected $table = 'tutor_sessions';

    protected $fillable = [
        'tutor_assignment_id',
        'tutor_profile_id',
        'user_id',
        'scheduled_at',
        'started_at',
        'ended_at',
        'duration_minutes',
        'mode',
        'location',
        'status',
        'notes',
        'cancellation_reason',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
        'duration_minutes' => 'integer',
    ];

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(TutorAssignment::class, 'tutor_assignment_id');
    }

    public function tutorProfile(): BelongsTo
    {
        return $this->belongsTo(TutorProfile::class, 'tutor_profile_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
