<?php

namespace App\Models\Intelligence;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SocialMetric extends BaseModel
{
    protected $fillable = ['competitor_id', 'platform', 'followers_count', 'engagement_rate', 'recorded_at'];

    public function account(): BelongsTo
    {
        return $this->belongsTo(CompetitorSocialAccount::class, 'account_id');
    }
}
