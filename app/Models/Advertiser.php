<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * A company that buys sponsorship ad space.
 */
class Advertiser extends Model
{
    use SoftDeletes;

    public const STATUSES = ['active', 'inactive', 'archived'];

    protected $fillable = [
        'company_name', 'contact_person', 'email', 'phone', 'address', 'website_url',
        'logo_path', 'industry', 'status', 'internal_notes', 'is_legacy', 'created_by',
    ];

    protected $casts = [
        'is_legacy' => 'boolean',
    ];

    public function agreements()
    {
        return $this->hasMany(AdAgreement::class, 'advertiser_id');
    }

    public function campaigns()
    {
        return $this->hasMany(AdCampaign::class, 'advertiser_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
