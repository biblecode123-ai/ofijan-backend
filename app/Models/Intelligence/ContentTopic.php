<?php

namespace App\Models\Intelligence;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContentTopic extends BaseModel
{
    protected $fillable = ['content_id', 'topic_name'];

    public function content(): BelongsTo
    {
        return $this->belongsTo(CompetitorContent::class, 'content_id');
    }
}
