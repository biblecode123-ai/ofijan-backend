<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class University extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name_am',
        'name_en',
        'institution_type',
        'generation',
        'distance_from_aa_km',
        'weather_description',
        'cafe_quality_info',
        'restroom_condition',
        'utilities_status',
        'cost_of_living_index',
        'official_website',
        'general_notes',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function campuses(): HasMany
    {
        return $this->hasMany(Campus::class);
    }

    public function travelRoute(): HasOne
    {
        return $this->hasOne(TravelRoute::class);
    }

    public function socialMediaHandles(): HasMany
    {
        return $this->hasMany(SocialMediaHandle::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(UniversityReview::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function getNameAttribute(): string
    {
        return $this->name_en ?? $this->name_am ?? '';
    }
}
