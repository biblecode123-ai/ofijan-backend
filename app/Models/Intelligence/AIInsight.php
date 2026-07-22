<?php

namespace App\Models\Intelligence;

use App\Models\BaseModel;

class AIInsight extends BaseModel
{
    protected $fillable = ['type', 'content', 'confidence_score'];
}
