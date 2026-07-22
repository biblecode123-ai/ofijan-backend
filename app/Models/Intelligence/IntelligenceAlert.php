<?php

namespace App\Models\Intelligence;

use App\Models\BaseModel;

class IntelligenceAlert extends BaseModel
{
    protected $fillable = ['alert_type', 'message', 'severity', 'is_read'];
}
