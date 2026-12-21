<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdCampaignDailyStatistic extends Model
{
    protected $table = 'ad_campaign_daily_statistics';

    protected $fillable = [
        'campaign_id', 'creative_id', 'placement_id', 'channel', 'date', 'served', 'impressions',
        'unique_impressions', 'clicks', 'dismissals',
    ];

    protected $casts = [
        'date' => 'date:Y-m-d',
        'served' => 'integer',
        'impressions' => 'integer',
        'unique_impressions' => 'integer',
        'clicks' => 'integer',
        'dismissals' => 'integer',
    ];

    public function campaign()
    {
        return $this->belongsTo(AdCampaign::class, 'campaign_id');
    }
}
