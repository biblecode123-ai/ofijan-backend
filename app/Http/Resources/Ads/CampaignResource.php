<?php

namespace App\Http\Resources\Ads;

use App\Services\Ads\AdAnalyticsService;
use Illuminate\Http\Resources\Json\JsonResource;

class CampaignResource extends JsonResource
{
    public function toArray($request)
    {
        $stats = $this->resource->getAttribute('stats_row');
        $agreement = $this->agreement;

        return [
            'id' => $this->id,
            'advertiser_id' => $this->advertiser_id,
            'agreement_id' => $this->agreement_id,
            'advertiser' => $this->advertiser ? ['id' => $this->advertiser->id, 'company_name' => $this->advertiser->company_name] : null,
            'agreement' => $agreement ? [
                'id' => $agreement->id,
                'agreement_number' => $agreement->agreement_number,
                'title' => $agreement->title,
                'agreement_status' => $agreement->agreement_status,
                'payment_status' => $agreement->payment_status,
            ] : null,
            'campaign_name' => $this->campaign_name,
            'campaign_description' => $this->campaign_description,
            'campaign_type' => $this->campaign_type,
            'start_at' => $this->start_at?->toIso8601String(),
            'end_at' => $this->end_at?->toIso8601String(),
            'campaign_status' => $this->campaign_status,
            'effective_status' => $this->resource->effectiveStatus(),
            'priority' => (int) $this->priority,
            'delivery_mode' => $this->delivery_mode,
            'frequency_cap_daily' => $this->frequency_cap_daily,
            'frequency_cap_total' => $this->frequency_cap_total,
            'cooldown_seconds' => $this->cooldown_seconds,
            'daily_limit' => $this->daily_limit,
            'total_impression_target' => $this->total_impression_target,
            'total_click_target' => $this->total_click_target,
            'agreement_exception_reason' => $this->agreement_exception_reason,
            'payment_override_reason' => $this->payment_override_reason,
            'payment_override_by' => $this->overrider ? ['id' => $this->overrider->id, 'name' => $this->overrider->name] : $this->payment_override_by,
            'rejection_reason' => $this->rejection_reason,
            'cancellation_reason' => $this->cancellation_reason,
            'is_legacy' => (bool) $this->is_legacy,
            'legacy_ad_id' => $this->legacy_ad_id,
            'placements' => $this->campaignPlacements->map(fn ($cp) => [
                'id' => $cp->id,
                'placement_id' => $cp->placement_id,
                'placement_key' => $cp->placement->placement_key ?? null,
                'placement_name' => $cp->placement->placement_name ?? null,
                'channel' => $cp->channel,
                'start_at' => $cp->start_at?->toIso8601String(),
                'end_at' => $cp->end_at?->toIso8601String(),
                'status' => $cp->status,
            ])->values(),
            'targeting' => $this->targeting->map(fn ($t) => [
                'id' => $t->id, 'rule_type' => $t->rule_type, 'value' => $t->value, 'mode' => $t->mode,
            ])->values(),
            'creatives_count' => (int) ($this->creatives_count ?? $this->creatives()->count()),
            'approved_creatives_count' => (int) ($this->approved_creatives_count ?? $this->creatives()->where('creative_status', 'approved')->count()),
            'stats' => [
                'served' => (int) ($stats['served'] ?? 0),
                'impressions' => (int) ($stats['impressions'] ?? 0),
                'clicks' => (int) ($stats['clicks'] ?? 0),
                'ctr' => AdAnalyticsService::ctr($stats['clicks'] ?? 0, $stats['impressions'] ?? 0),
            ],
            'approved_by' => $this->approver ? ['id' => $this->approver->id, 'name' => $this->approver->name] : $this->approved_by,
            'approved_at' => $this->approved_at?->toIso8601String(),
            'created_by' => $this->creator ? ['id' => $this->creator->id, 'name' => $this->creator->name] : $this->created_by,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
