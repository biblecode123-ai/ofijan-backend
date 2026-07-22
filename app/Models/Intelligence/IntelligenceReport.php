<?php

namespace App\Models\Intelligence;

use App\Models\BaseModel;

class IntelligenceReport extends BaseModel
{
    protected $fillable = ['title', 'content', 'generated_at'];
}
