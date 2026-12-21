<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * The exclusive "Official Title Sponsor" of Ofijan for a date range.
 *
 * The row holds a working copy edited in the CMS. Publishing copies it into
 * published_snapshot, which is all the public site ever reads, so edits stay
 * private until the next publish. See App\Services\Ads\TitleSponsorService.
 */
class AdTitleSponsorship extends Model
{
    use SoftDeletes;

    public const PUBLICATION_STATUSES = ['draft', 'published', 'inactive'];

    /** Shown statuses (worked out, not stored). */
    public const STATUSES = ['draft', 'scheduled', 'active', 'expired', 'inactive'];

    protected $fillable = [
        'advertiser_id', 'agreement_id', 'sponsor_name', 'description', 'partnership_statement',
        'website_url', 'cta_text', 'cta_url', 'logo_path', 'logo_width', 'logo_height',
        'logo_dark_path', 'logo_dark_width', 'logo_dark_height', 'logo_alt', 'start_date', 'end_date',
        'internal_notes', 'publication_status', 'has_unpublished_changes', 'published_snapshot',
        'published_start_date', 'published_end_date', 'published_at', 'published_by', 'publish_count',
        'deactivated_at', 'deactivated_by', 'deactivation_reason', 'created_by', 'updated_by',
    ];

    protected $casts = [
        'start_date' => 'date:Y-m-d',
        'end_date' => 'date:Y-m-d',
        'published_start_date' => 'date:Y-m-d',
        'published_end_date' => 'date:Y-m-d',
        'published_snapshot' => 'array',
        'has_unpublished_changes' => 'boolean',
        'published_at' => 'datetime',
        'deactivated_at' => 'datetime',
        'logo_width' => 'integer',
        'logo_height' => 'integer',
        'logo_dark_width' => 'integer',
        'logo_dark_height' => 'integer',
        'publish_count' => 'integer',
    ];

    public function advertiser()
    {
        return $this->belongsTo(Advertiser::class, 'advertiser_id')->withTrashed();
    }

    public function agreement()
    {
        return $this->belongsTo(AdAgreement::class, 'agreement_id')->withTrashed();
    }

    public function placements()
    {
        return $this->hasMany(AdTitleSponsorPlacement::class, 'title_sponsorship_id');
    }

    public function publisher()
    {
        return $this->belongsTo(User::class, 'published_by');
    }

    public function deactivator()
    {
        return $this->belongsTo(User::class, 'deactivated_by');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
