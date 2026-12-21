<?php

namespace App\Http\Resources\Ads;

use App\Services\Ads\AdItemPresenter;
use Illuminate\Http\Resources\Json\JsonResource;

class CreativeResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'campaign_id' => $this->campaign_id,
            'campaign' => $this->whenLoaded('campaign', fn () => $this->campaign ? [
                'id' => $this->campaign->id,
                'campaign_name' => $this->campaign->campaign_name,
                'advertiser' => $this->campaign->relationLoaded('advertiser') && $this->campaign->advertiser
                    ? ['id' => $this->campaign->advertiser->id, 'company_name' => $this->campaign->advertiser->company_name] : null,
            ] : null),
            'title' => $this->title,
            'description' => $this->description,
            'media_type' => $this->media_type,
            'media_url' => AdItemPresenter::mediaUrl($this->media_path),
            'thumbnail_url' => AdItemPresenter::mediaUrl($this->thumbnail_path),
            'media_mime' => $this->media_mime,
            'media_size' => $this->media_size,
            'click_url' => $this->click_url,
            'call_to_action' => $this->call_to_action,
            'alt_text' => $this->alt_text,
            'creative_status' => $this->creative_status,
            'approval_notes' => $this->approval_notes,
            'replaces_creative_id' => $this->replaces_creative_id,
            'is_legacy' => (bool) $this->is_legacy,
            'approved_by' => $this->approver ? ['id' => $this->approver->id, 'name' => $this->approver->name] : $this->approved_by,
            'approved_at' => $this->approved_at?->toIso8601String(),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
