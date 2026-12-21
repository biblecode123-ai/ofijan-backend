<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdCampaignTargeting extends Model
{
    public const RULE_TYPES = ['audience', 'department', 'category'];
    public const MODES = ['include', 'exclude'];
    public const AUDIENCES = ['all', 'guest', 'registered_free'];

    protected $table = 'ad_campaign_targeting';

    protected $fillable = ['campaign_id', 'rule_type', 'value', 'mode'];

    public function campaign()
    {
        return $this->belongsTo(AdCampaign::class, 'campaign_id');
    }
}
