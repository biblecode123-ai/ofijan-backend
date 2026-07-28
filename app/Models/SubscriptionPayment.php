<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubscriptionPayment extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'subscription_payments';

    protected $fillable = [
        'user_id',
        'plan_id',
        'plan_name',
        'plan_price',
        'payment_account_id',
        'amount',
        'transaction_id',
        'payment_method',
        'screenshot',
        'notes',
        'admin_note',
        'status',
        'admin_id',
        'approved_at',
        'receipt_uploaded_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'plan_price' => 'decimal:2',
        'approved_at' => 'datetime',
        'receipt_uploaded_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function paymentAccount(): BelongsTo
    {
        return $this->belongsTo(PaymentAccount::class);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function scopeReUploadRequested($query)
    {
        return $query->where('status', 're_upload_requested');
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public function isReUploadRequested(): bool
    {
        return $this->status === 're_upload_requested';
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending' => 'Pending Verification',
            'approved' => 'Approved',
            'rejected' => 'Rejected',
            're_upload_requested' => 'Re-upload Requested',
            default => 'Unknown',
        };
    }
}
