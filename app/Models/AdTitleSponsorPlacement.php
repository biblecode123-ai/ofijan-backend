<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * How the title sponsor shows on one page (on/off, variant, message, CTA).
 */
class AdTitleSponsorPlacement extends Model
{
    protected $fillable = ['title_sponsorship_id', 'page_key', 'is_enabled', 'variant', 'display_message', 'show_cta'];

    protected $casts = [
        'is_enabled' => 'boolean',
        'show_cta' => 'boolean',
    ];

    public function sponsorship()
    {
        return $this->belongsTo(AdTitleSponsorship::class, 'title_sponsorship_id');
    }
}
