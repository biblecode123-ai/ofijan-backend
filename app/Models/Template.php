<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Template extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'category_id',
        'file_path',
        'preview_images',
        'is_premium',
        'downloads_count',
    ];

    protected $casts = [
        'preview_images' => 'array',
        'is_premium' => 'boolean',
        'downloads_count' => 'integer',
    ];

    /**
     * Get the category that owns the template.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(TemplateCategory::class, 'category_id');
    }

    /**
     * Get the downloads for this template.
     */
    public function downloads(): HasMany
    {
        return $this->hasMany(TemplateDownload::class, 'template_id');
    }

    /**
     * Increment download count.
     */
    public function incrementDownloads(): void
    {
        $this->increment('downloads_count');
    }

    /**
     * Check if user has downloaded this template.
     */
    public function hasUserDownloaded(int $userId): bool
    {
        return $this->downloads()->where('user_id', $userId)->exists();
    }

    /**
     * Scope for premium templates.
     */
    public function scopePremium($query)
    {
        return $query->where('is_premium', true);
    }

    /**
     * Scope for free templates.
     */
    public function scopeFree($query)
    {
        return $query->where('is_premium', false);
    }

    /**
     * Get preview images as array.
     */
    public function getPreviewImagesArray(): array
    {
        return $this->preview_images ?? [];
    }
}
