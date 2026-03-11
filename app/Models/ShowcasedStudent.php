<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShowcasedStudent extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'profile_type',
        'tutor_profile_id',
        'start_date',
        'end_date',
        'status',
    ];

    protected $casts = [
        'profile_type' => 'string',
        'start_date' => 'date',
        'end_date' => 'date',
        'status' => 'string',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function tutorProfile()
    {
        return $this->belongsTo(TutorProfile::class, 'tutor_profile_id');
    }

    /**
     * Check if showcase is currently active.
     */
    public function isActive()
    {
        if ($this->status !== 'active') {
            return false;
        }

        $now = now()->toDateString();

        if ($this->start_date && $now < $this->start_date) {
            return false;
        }

        if ($this->end_date && $now > $this->end_date) {
            return false;
        }

        return true;
    }

    /**
     * Get profile type label.
     */
    public function getProfileTypeLabelAttribute()
    {
        return $this->profile_type === 'competition' ? 'Competition Winner' : 'Top Achiever';
    }
}
