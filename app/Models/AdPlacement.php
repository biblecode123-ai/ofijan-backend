<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A fixed ad slot rendered by the website or the Android app.
 */
class AdPlacement extends Model
{
    protected $fillable = [
        'placement_key', 'placement_name', 'description', 'supported_channels', 'supported_formats',
        'aspect_ratio', 'recommended_width', 'recommended_height', 'maximum_creatives',
        'frequency_cap_daily', 'cooldown_seconds', 'is_active', 'priority', 'legacy_placement',
    ];

    protected $casts = [
        'supported_channels' => 'array',
        'supported_formats' => 'array',
        'recommended_width' => 'integer',
        'recommended_height' => 'integer',
        'maximum_creatives' => 'integer',
        'frequency_cap_daily' => 'integer',
        'cooldown_seconds' => 'integer',
        'is_active' => 'boolean',
        'priority' => 'integer',
    ];

    public function campaignPlacements()
    {
        return $this->hasMany(AdCampaignPlacement::class, 'placement_id');
    }

    public function supportsChannel(string $channel): bool
    {
        return in_array($channel, (array) $this->supported_channels, true);
    }
}
