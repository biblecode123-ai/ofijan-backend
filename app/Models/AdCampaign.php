<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * A sponsorship campaign: when, where and how often an advertiser's
 * creatives show.
 */
class AdCampaign extends Model
{
    use SoftDeletes;

    public const STATUSES = ['draft', 'pending_approval', 'approved', 'scheduled', 'running', 'paused', 'completed', 'rejected', 'cancelled'];
    public const TYPES = ['sponsorship', 'banner', 'popup', 'video', 'text'];
    /** Statuses that may deliver (inside the date window). */
    public const DELIVERABLE_STATUSES = ['scheduled', 'running'];
    /** Statuses where approval-sensitive fields are locked. */
    public const LOCKED_STATUSES = ['approved', 'scheduled', 'running', 'paused'];

    protected $fillable = [
        'advertiser_id', 'agreement_id', 'campaign_name', 'campaign_description', 'campaign_type',
        'start_at', 'end_at', 'campaign_status', 'priority', 'delivery_mode', 'frequency_cap_daily',
        'frequency_cap_total', 'cooldown_seconds', 'daily_limit', 'total_impression_target',
        'total_click_target', 'agreement_exception_reason', 'payment_override_reason',
        'payment_override_by', 'rejection_reason', 'cancellation_reason', 'is_legacy', 'legacy_ad_id',
        'submitted_at', 'approved_by', 'approved_at', 'activated_at', 'paused_at', 'completed_at',
        'cancelled_at', 'created_by',
    ];

    protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime',
        'priority' => 'integer',
        'frequency_cap_daily' => 'integer',
        'frequency_cap_total' => 'integer',
        'cooldown_seconds' => 'integer',
        'daily_limit' => 'integer',
        'total_impression_target' => 'integer',
        'total_click_target' => 'integer',
        'is_legacy' => 'boolean',
        'legacy_ad_id' => 'integer',
        'submitted_at' => 'datetime',
        'approved_at' => 'datetime',
        'activated_at' => 'datetime',
        'paused_at' => 'datetime',
        'completed_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    public function advertiser()
    {
        return $this->belongsTo(Advertiser::class, 'advertiser_id')->withTrashed();
    }

    public function agreement()
    {
        return $this->belongsTo(AdAgreement::class, 'agreement_id')->withTrashed();
    }

    public function creatives()
    {
        return $this->hasMany(AdCampaignCreative::class, 'campaign_id');
    }

    public function campaignPlacements()
    {
        return $this->hasMany(AdCampaignPlacement::class, 'campaign_id');
    }

    public function targeting()
    {
        return $this->hasMany(AdCampaignTargeting::class, 'campaign_id');
    }

    public function dailyStatistics()
    {
        return $this->hasMany(AdCampaignDailyStatistic::class, 'campaign_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function overrider()
    {
        return $this->belongsTo(User::class, 'payment_override_by');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * running/scheduled/ended by the clock, for statuses that can deliver;
     * otherwise the stored status.
     */
    public function effectiveStatus(): string
    {
        $status = $this->campaign_status;
        if (! in_array($status, ['approved', 'scheduled', 'running', 'paused'], true)) {
            return $status;
        }
        $now = now();
        if ($this->end_at && $this->end_at->lt($now)) {
            return 'ended';
        }
        if ($status === 'paused' || $status === 'approved') {
            return $status;
        }

        return $this->start_at && $this->start_at->gt($now) ? 'scheduled' : 'running';
    }
}
