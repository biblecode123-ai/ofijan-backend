<?php

namespace App\Http\Resources\Ads;

use App\Services\Ads\AdItemPresenter;
use Illuminate\Http\Resources\Json\JsonResource;

class AdvertiserResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'company_name' => $this->company_name,
            'contact_person' => $this->contact_person,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address,
            'website_url' => $this->website_url,
            'logo_url' => AdItemPresenter::mediaUrl($this->logo_path),
            'industry' => $this->industry,
            'status' => $this->status,
            'internal_notes' => $this->internal_notes,
            'is_legacy' => (bool) $this->is_legacy,
            'agreements_count' => (int) ($this->agreements_count ?? $this->agreements()->count()),
            'campaigns_count' => (int) ($this->campaigns_count ?? $this->campaigns()->count()),
            'created_by' => $this->created_by,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
            'deleted_at' => $this->deleted_at?->toIso8601String(),
        ];
    }
}
