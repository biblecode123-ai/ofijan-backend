<?php

namespace App\Models\Intelligence;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SocialMetric extends BaseModel
{
    protected $fillable = ['account_id', 'metric_name', 'metric_value', 'recorded_at'];

    public function account(): BelongsTo
    {
        return $this->belongsTo(CompetitorSocialAccount::class, 'account_id');
    }
}
