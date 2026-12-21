<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * An image, video or text a campaign shows. Approved creatives are
 * immutable: a change goes through /replace (a pending copy).
 */
class AdCampaignCreative extends Model
{
    use SoftDeletes;

    public const STATUSES = ['draft', 'pending_review', 'approved', 'rejected', 'archived'];
    public const MEDIA_TYPES = ['image', 'video', 'text'];

    protected $table = 'ad_campaign_creatives';

    protected $fillable = [
        'campaign_id', 'title', 'description', 'media_type', 'media_path', 'media_mime', 'media_size',
        'thumbnail_path', 'media_items', 'is_slideshow', 'slideshow_timer', 'click_url', 'call_to_action',
        'alt_text', 'creative_status', 'approval_notes', 'replaces_creative_id', 'is_legacy', 'legacy_ad_id',
        'submitted_at', 'approved_by', 'approved_at', 'created_by',
    ];

    protected $casts = [
        'media_items' => 'array',
        'is_slideshow' => 'boolean',
        'slideshow_timer' => 'integer',
        'media_size' => 'integer',
        'is_legacy' => 'boolean',
        'legacy_ad_id' => 'integer',
        'replaces_creative_id' => 'integer',
        'submitted_at' => 'datetime',
        'approved_at' => 'datetime',
    ];

    public function campaign()
    {
        return $this->belongsTo(AdCampaign::class, 'campaign_id')->withTrashed();
    }

    public function replaces()
    {
        return $this->belongsTo(self::class, 'replaces_creative_id')->withTrashed();
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
