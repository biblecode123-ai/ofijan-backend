<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdAgreementPayment extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'agreement_id', 'amount_due', 'amount_paid', 'currency', 'payment_date', 'payment_reference',
        'payment_method', 'internal_notes', 'receipt_path', 'receipt_original_name', 'receipt_mime', 'recorded_by',
    ];

    protected $casts = [
        'amount_due' => 'decimal:2',
        'amount_paid' => 'decimal:2',
        'payment_date' => 'date:Y-m-d',
    ];

    public function agreement()
    {
        return $this->belongsTo(AdAgreement::class, 'agreement_id');
    }

    public function recorder()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
