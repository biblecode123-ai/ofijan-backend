<?php

namespace App\Models\Intelligence;

use App\Models\BaseModel;

class AIInsight extends BaseModel
{
    protected $table = 'ai_insights';
    protected $fillable = ['competitor_id', 'insight', 'category'];
}
