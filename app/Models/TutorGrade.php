<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TutorGrade extends Model
{
    use HasFactory;

    protected $fillable = [
        'tutor_profile_id',
        'grade_level',
        'hourly_rate',
        'is_negotiable',
    ];

    protected $casts = [
        'grade_level' => 'integer',
        'hourly_rate' => 'decimal:2',
        'is_negotiable' => 'boolean',
    ];

    public function tutorProfile()
    {
        return $this->belongsTo(TutorProfile::class, 'tutor_profile_id');
    }

    /**
     * Get the formatted hourly rate.
     */
    public function getFormattedRateAttribute()
    {
        if ($this->is_negotiable) {
            return 'Negotiable';
        }

        return $this->hourly_rate ? '$'.number_format($this->hourly_rate, 2).'/hr' : 'Not set';
    }
}
