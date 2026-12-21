<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * An agreement (contract) with an advertiser. payment_status is computed
 * from its payments unless an admin set it to refunded or cancelled.
 */
class AdAgreement extends Model
{
    use SoftDeletes;

    public const STATUSES = ['draft', 'pending', 'approved', 'active', 'completed', 'cancelled', 'expired'];
    public const SETTABLE_STATUSES = ['draft', 'pending', 'active', 'completed', 'cancelled', 'expired'];
    public const PAYMENT_STATUSES = ['unpaid', 'partially_paid', 'paid', 'refunded', 'cancelled'];
    public const MANUAL_PAYMENT_STATUSES = ['refunded', 'cancelled'];

    protected $fillable = [
        'advertiser_id', 'agreement_number', 'title', 'description', 'total_amount', 'currency',
        'start_date', 'end_date', 'payment_terms', 'channels', 'placement_keys', 'target_audience',
        'deliverables', 'special_conditions', 'internal_notes', 'allow_exclusive', 'agreement_status',
        'payment_status', 'status_reason', 'contract_path', 'contract_original_name', 'contract_mime',
        'approved_by', 'approved_at', 'created_by',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'start_date' => 'date:Y-m-d',
        'end_date' => 'date:Y-m-d',
        'channels' => 'array',
        'placement_keys' => 'array',
        'allow_exclusive' => 'boolean',
        'approved_at' => 'datetime',
    ];

    public function advertiser()
    {
        return $this->belongsTo(Advertiser::class, 'advertiser_id')->withTrashed();
    }

    public function payments()
    {
        return $this->hasMany(AdAgreementPayment::class, 'agreement_id')->orderByDesc('payment_date')->orderByDesc('id');
    }

    public function campaigns()
    {
        return $this->hasMany(AdCampaign::class, 'agreement_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function amountPaid(): float
    {
        return round((float) $this->payments()->sum('amount_paid'), 2);
    }

    /** Payment status from the recorded payments. */
    public function computePaymentStatus(): string
    {
        if (in_array($this->payment_status, self::MANUAL_PAYMENT_STATUSES, true)) {
            return $this->payment_status;
        }
        $paid = $this->amountPaid();
        $total = round((float) $this->total_amount, 2);
        if ($paid <= 0) {
            return $total <= 0 ? 'paid' : 'unpaid';
        }

        return $paid + 0.001 >= $total ? 'paid' : 'partially_paid';
    }

    public function refreshPaymentStatus(): void
    {
        $status = $this->computePaymentStatus();
        if ($status !== $this->payment_status) {
            $this->payment_status = $status;
            $this->save();
        }
    }

    public function isUsable(): bool
    {
        return in_array($this->agreement_status, ['approved', 'active'], true);
    }
}
