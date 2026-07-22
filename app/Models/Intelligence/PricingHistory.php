<?php

namespace App\Models\Intelligence;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PricingHistory extends BaseModel
{
    protected $fillable = ['pricing_id', 'price', 'changed_at'];

    public function pricing(): BelongsTo
    {
        return $this->belongsTo(CompetitorPricing::class, 'pricing_id');
    }
}
