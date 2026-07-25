<?php

namespace App\Models\Intelligence;

use App\Models\BaseModel;

class MarketingCampaign extends BaseModel
{
    protected $fillable = ['name', 'start_date', 'end_date', 'competitor_id'];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];
}
