<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'telegram_username',
        'telegram_chat_id',
        'is_premium',
        'premium_expires_at',
        'google_id',
        'avatar',
        'email_verified',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'is_premium' => 'boolean',
        'premium_expires_at' => 'datetime',
        'email_verified' => 'boolean',
    ];

    /**
     * Check if user has premium status.
     *
     * @return bool
     */
    public function isPremium()
    {
        if (!$this->is_premium) {
            return false;
        }
        
        // Check if premium has expired
        if ($this->premium_expires_at && $this->premium_expires_at->isPast()) {
            return false;
        }
        
        return true;
    }

    /**
     * Check if user is a guest (not authenticated).
     *
     * @return bool
     */
    public static function isGuest($user)
    {
        return $user === null;
    }

    public function questions()
    {
        return $this->hasMany(Question::class, 'created_by');
    }

    public function exams()
    {
        return $this->hasMany(Exam::class, 'created_by');
    }

    public function examAttempts()
    {
        return $this->hasMany(ExamAttempt::class, 'student_id');
    }

    public function studentScholarshipPreferences()
    {
        return $this->hasMany(StudentScholarshipPreference::class, 'student_id');
    }

    public function studentExamPreferences()
    {
        return $this->hasMany(StudentExamPreference::class, 'student_id');
    }

    public function studentActivityLogs()
    {
        return $this->hasMany(StudentActivityLog::class, 'student_id');
    }

    /**
     * Get tutor profile for this user.
     */
    public function tutorProfile()
    {
        return $this->hasOne(TutorProfile::class, 'student_id');
    }

    /**
     * Get showcased student record for this user.
     */
    public function showcasedStudent()
    {
        return $this->hasOne(ShowcasedStudent::class, 'student_id');
    }

    /**
     * Get messages sent by this user.
     */
    public function sentTutorMessages()
    {
        return $this->hasMany(TutorMessage::class, 'sender_id');
    }

    /**
     * Get messages received by this user.
     */
    public function receivedTutorMessages()
    {
        return $this->hasMany(TutorMessage::class, 'receiver_id');
    }
}
