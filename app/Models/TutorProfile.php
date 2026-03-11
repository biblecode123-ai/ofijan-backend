<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TutorProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'bio',
        'status',
    ];

    protected $casts = [
        'status' => 'string',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function grades()
    {
        return $this->hasMany(TutorGrade::class, 'tutor_profile_id');
    }

    public function showcasedStudent()
    {
        return $this->hasOne(ShowcasedStudent::class, 'tutor_profile_id');
    }

    public function sentMessages()
    {
        return $this->hasMany(TutorMessage::class, 'sender_id');
    }

    public function receivedMessages()
    {
        return $this->hasMany(TutorMessage::class, 'receiver_id');
    }

    /**
     * Check if tutor is active.
     */
    public function isActive()
    {
        return $this->status === 'active';
    }

    /**
     * Activate the tutor profile.
     */
    public function activate()
    {
        $this->status = 'active';
        $this->save();
    }

    /**
     * Deactivate the tutor profile.
     */
    public function deactivate()
    {
        $this->status = 'inactive';
        $this->save();
    }
}
