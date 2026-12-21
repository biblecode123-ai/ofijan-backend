<?php

namespace App\Http\Resources\Ads;

use Illuminate\Http\Resources\Json\JsonResource;

class PlacementResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'placement_key' => $this->placement_key,
            'placement_name' => $this->placement_name,
            'description' => $this->description,
            'supported_channels' => $this->supported_channels ?? [],
            'supported_formats' => $this->supported_formats ?? [],
            'aspect_ratio' => $this->aspect_ratio,
            'recommended_width' => $this->recommended_width,
            'recommended_height' => $this->recommended_height,
            'maximum_creatives' => $this->maximum_creatives,
            'frequency_cap_daily' => $this->frequency_cap_daily,
            'cooldown_seconds' => $this->cooldown_seconds,
            'is_active' => (bool) $this->is_active,
            'priority' => (int) $this->priority,
            'legacy_placement' => $this->legacy_placement,
            'active_campaigns_count' => (int) ($this->active_campaigns_count ?? 0),
        ];
    }
}
