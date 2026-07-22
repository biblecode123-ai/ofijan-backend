<?php

namespace App\Models\Intelligence;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AppReview extends BaseModel
{
    protected $fillable = ['app_id', 'rating', 'review_text', 'reviewed_at'];

    public function app(): BelongsTo
    {
        return $this->belongsTo(CompetitorApp::class, 'app_id');
    }
}
