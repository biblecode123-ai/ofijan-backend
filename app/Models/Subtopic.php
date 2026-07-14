<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Subtopic extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'sub_topics';

    protected $fillable = [
        'topic_id',
        'title',
        'content',
        'sort_order',
        'is_active',
        'has_visualization',
        'visualization_type',
        'visualization_config',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
        'has_visualization' => 'boolean',
        'visualization_config' => 'array',
    ];

    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class);
    }
}
