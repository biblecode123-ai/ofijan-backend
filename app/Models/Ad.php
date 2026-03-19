<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ad extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'ad_type',
        'media_url',
        'placement',
        'start_date',
        'expiration_date',
        'created_by',
        'is_active',
        'slideshow_timer',
        'is_slideshow',
    ];

    protected $casts = [
        'start_date' => 'date',
        'expiration_date' => 'date',
        'is_active' => 'boolean',
        'is_slideshow' => 'boolean',
    ];

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the media for this ad.
     */
    public function media()
    {
        return $this->hasMany(AdMedia::class, 'ad_id')->orderBy('sort_order');
    }
}
