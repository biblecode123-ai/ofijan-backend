<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PastPaperSet extends Model
{
    protected $fillable = [
        'department_id', 'department_label', 'slug', 'title', 'year_ec', 'year_gc', 'kind', 'variant',
        'source_folder', 'question_count', 'free_count', 'is_published',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'year_ec' => 'integer',
        'question_count' => 'integer',
        'free_count' => 'integer',
    ];

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(PastPaperQuestion::class)->orderBy('number');
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }
}
