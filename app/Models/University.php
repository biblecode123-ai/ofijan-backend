<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class University extends Model
{
    protected $guarded = [];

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
}
