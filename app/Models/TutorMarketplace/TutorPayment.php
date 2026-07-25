<?php

namespace App\Models\TutorMarketplace;

use App\Models\TutorProfile;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property int $tutor_assignment_id
 * @property int $tutor_profile_id
 * @property int|null $session_id
 * @property float $amount
 * @property string $currency
 * @property string|null $payment_method
 * @property string|null $transaction_reference
 * @property string $status
 * @property string|null $paid_at
 * @property string|null $notes
 * @property-read TutorAssignment $assignment
 * @property-read TutorProfile $tutorProfile
 * @property-read TutorSession|null $session
 */
class TutorPayment extends Model
{
    use SoftDeletes;

    protected $table = 'tutor_payments';

    protected $fillable = [
        'tutor_assignment_id',
        'tutor_profile_id',
        'session_id',
        'amount',
        'currency',
        'payment_method',
        'transaction_reference',
        'status',
        'paid_at',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(TutorAssignment::class, 'tutor_assignment_id');
    }

    public function tutorProfile(): BelongsTo
    {
        return $this->belongsTo(TutorProfile::class, 'tutor_profile_id');
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(TutorSession::class, 'session_id');
    }
}
