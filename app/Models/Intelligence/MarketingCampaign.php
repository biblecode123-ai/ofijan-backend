<?php

namespace App\Models\Intelligence;

use App\Models\BaseModel;

class MarketingCampaign extends BaseModel
{
    protected $fillable = ['name', 'channel', 'start_date', 'end_date', 'status'];
}
