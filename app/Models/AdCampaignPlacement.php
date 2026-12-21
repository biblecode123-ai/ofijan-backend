<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdCampaignPlacement extends Model
{
    protected $fillable = ['campaign_id', 'placement_id', 'channel', 'start_at', 'end_at', 'status'];

    protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime',
    ];

    public function campaign()
    {
        return $this->belongsTo(AdCampaign::class, 'campaign_id');
    }

    public function placement()
    {
        return $this->belongsTo(AdPlacement::class, 'placement_id');
    }
}
