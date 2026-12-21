<?php

namespace App\Http\Resources\Ads;

use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'agreement_id' => $this->agreement_id,
            'amount_due' => $this->amount_due,
            'amount_paid' => $this->amount_paid,
            'currency' => $this->currency,
            'payment_date' => $this->payment_date?->toDateString(),
            'payment_reference' => $this->payment_reference,
            'payment_method' => $this->payment_method,
            'internal_notes' => $this->internal_notes,
            'recorded_by' => $this->recorder ? ['id' => $this->recorder->id, 'name' => $this->recorder->name] : null,
            'has_receipt' => (bool) $this->receipt_path,
            'receipt_file_name' => $this->receipt_path ? ($this->receipt_original_name ?: basename($this->receipt_path)) : null,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
