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
 * @property int $tutor_request_id
 * @property int $tutor_profile_id
 * @property int $assigned_by
 * @property float $agreed_hourly_rate
 * @property float|null $estimated_hours
 * @property string|null $start_date
 * @property string $status
 * @property string|null $notes
 * @property int|null $reassigned_from_id
 * @property string|null $cancelled_at
 * @property int|null $cancelled_by
 * @property string|null $cancellation_reason
 * @property-read TutorRequest $request
 * @property-read TutorProfile $tutorProfile
 * @property-read User $assigner
 * @property-read User|null $canceller
 * @property-read TutorAssignment|null $reassignedFrom
 * @property-read \Illuminate\Database\Eloquent\Collection|TutorAssignment[] $reassignments
 * @property-read \Illuminate\Database\Eloquent\Collection|TutorSession[] $sessions
 * @property-read \Illuminate\Database\Eloquent\Collection|TutorPayment[] $payments
 */
class TutorAssignment extends Model
{
    use SoftDeletes;

    protected $table = 'tutor_assignments';

    protected $fillable = [
        'tutor_request_id',
        'tutor_profile_id',
        'assigned_by',
        'agreed_hourly_rate',
        'estimated_hours',
        'start_date',
        'status',
        'notes',
        'reassigned_from_id',
        'cancelled_at',
        'cancelled_by',
        'cancellation_reason',
    ];

    protected $casts = [
        'agreed_hourly_rate' => 'decimal:2',
        'estimated_hours' => 'decimal:2',
        'start_date' => 'date',
        'cancelled_at' => 'datetime',
    ];

    public function request(): BelongsTo
    {
        return $this->belongsTo(TutorRequest::class, 'tutor_request_id');
    }

    public function tutorProfile(): BelongsTo
    {
        return $this->belongsTo(TutorProfile::class, 'tutor_profile_id');
    }

    public function assigner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function canceller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    public function reassignedFrom(): BelongsTo
    {
        return $this->belongsTo(self::class, 'reassigned_from_id');
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(TutorSession::class, 'tutor_assignment_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(TutorPayment::class, 'tutor_assignment_id');
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }
}
