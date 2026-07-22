<?php

namespace App\Models\Intelligence;

use App\Models\BaseModel;

class DiscoveredEntity extends BaseModel
{
    protected $fillable = ['entity_name', 'entity_type', 'source_url', 'metadata'];

    protected $casts = [
        'metadata' => 'array',
    ];
}
