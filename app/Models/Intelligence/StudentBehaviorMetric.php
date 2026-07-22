<?php

namespace App\Models\Intelligence;

use App\Models\BaseModel;

class StudentBehaviorMetric extends BaseModel
{
    protected $fillable = ['user_id', 'metric_name', 'metric_value', 'recorded_at'];
}
