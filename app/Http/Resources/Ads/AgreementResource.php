<?php

namespace App\Http\Resources\Ads;

use Illuminate\Http\Resources\Json\JsonResource;

class AgreementResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'advertiser_id' => $this->advertiser_id,
            'advertiser' => $this->whenLoaded('advertiser', fn () => $this->advertiser
                ? ['id' => $this->advertiser->id, 'company_name' => $this->advertiser->company_name] : null),
            'agreement_number' => $this->agreement_number,
            'title' => $this->title,
            'description' => $this->description,
            'total_amount' => $this->total_amount,
            'currency' => $this->currency,
            'start_date' => $this->start_date?->toDateString(),
            'end_date' => $this->end_date?->toDateString(),
            'payment_terms' => $this->payment_terms,
            'channels' => $this->channels ?? [],
            'placement_keys' => $this->placement_keys ?? [],
            'target_audience' => $this->target_audience,
            'deliverables' => $this->deliverables,
            'special_conditions' => $this->special_conditions,
            'internal_notes' => $this->internal_notes,
            'allow_exclusive' => (bool) $this->allow_exclusive,
            'agreement_status' => $this->agreement_status,
            'payment_status' => $this->payment_status,
            'status_reason' => $this->status_reason,
            'has_contract' => (bool) $this->contract_path,
            'contract_file_name' => $this->contract_path ? ($this->contract_original_name ?: basename($this->contract_path)) : null,
            'approved_by' => $this->approver ? ['id' => $this->approver->id, 'name' => $this->approver->name] : $this->approved_by,
            'approved_at' => $this->approved_at?->toIso8601String(),
            'campaigns_count' => (int) ($this->campaigns_count ?? $this->campaigns()->count()),
            'created_by' => $this->created_by,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
