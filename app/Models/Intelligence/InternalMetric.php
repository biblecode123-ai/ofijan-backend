<?php

namespace App\Models\Intelligence;

use App\Models\BaseModel;

class InternalMetric extends BaseModel
{
    protected $fillable = ['metric_name', 'metric_value', 'recorded_at'];

    protected $casts = [
        'recorded_at' => 'datetime',
        'metric_value' => 'decimal:2',
    ];
}
