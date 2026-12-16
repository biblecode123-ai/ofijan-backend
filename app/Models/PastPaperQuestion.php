<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PastPaperQuestion extends Model
{
    protected $fillable = ['past_paper_set_id', 'number', 'is_free', 'question_text', 'options'];

    protected $casts = [
        'is_free' => 'boolean',
        'options' => 'array',
        'number' => 'integer',
    ];

    public function set(): BelongsTo
    {
        return $this->belongsTo(PastPaperSet::class, 'past_paper_set_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(PastPaperImage::class)->orderBy('position');
    }
}
