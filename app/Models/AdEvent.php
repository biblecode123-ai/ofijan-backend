<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Raw impression/click/dismiss event (pruned after the retention window).
 */
class AdEvent extends Model
{
    public const TYPES = ['impression', 'click', 'dismiss'];

    public const UPDATED_AT = null;

    protected $fillable = [
        'event_type', 'campaign_id', 'creative_id', 'advertiser_id', 'placement_id', 'legacy_ad_id',
        'title_sponsorship_id', 'page_key',
        'channel', 'viewer_hash', 'user_id', 'ip_hash', 'token_hash', 'idempotency_key', 'is_unique',
        'occurred_at',
    ];

    protected $casts = [
        'is_unique' => 'boolean',
        'occurred_at' => 'datetime',
    ];
}
