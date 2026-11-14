<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * App\Models\ApprovedPayment
 *
 * The single source of truth for ALL revenue calculations.
 * Records are created when a payment request is approved and retained for audit.
 * Use the approved scope for net revenue; refunded/reversed records remain visible for reconciliation.
 *
 * @property int $id
 * @property int $payment_request_id
 * @property int $user_id
 * @property int|null $subscription_id
 * @property int|null $plan_id
 * @property float $amount
 * @property string|null $payment_method
 * @property string|null $transaction_id
 * @property int|null $approved_by
 * @property \Illuminate\Support\Carbon $approved_at
 * @property string|null $plan_name
 * @property float $plan_price
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $user
 * @property-read \App\Models\Plan|null $plan
 * @property-read \App\Models\Subscription|null $subscription
 * @property-read \App\Models\SubscriptionPayment $paymentRequest
 * @property-read \App\Models\User $approver
 */
class ApprovedPayment extends Model
{
    use HasFactory;

    protected $table = 'approved_payments';

    protected $fillable = [
        'payment_request_id',
        'user_id',
        'subscription_id',
        'plan_id',
        'amount',
        'payment_method',
        'transaction_id',
        'approved_by',
        'approved_at',
        'plan_name',
        'plan_price',
        'status',
        'reversed_at',
        'reversal_reason',
    ];

    protected $casts = [
        'amount'      => 'decimal:2',
        'plan_price'  => 'decimal:2',
        'approved_at' => 'datetime',
        'reversed_at' => 'datetime',
    ];

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    // ──────────────────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────────────────

    /**
     * The original payment request that was approved.
     */
    public function paymentRequest(): BelongsTo
    {
        return $this->belongsTo(SubscriptionPayment::class, 'payment_request_id');
    }

    /**
     * The student who made the payment.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The plan the student purchased.
     */
    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    /**
     * The subscription created from this approval.
     */
    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }

    /**
     * The admin who approved this payment.
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
