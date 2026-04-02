<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Notifications\Messages\MailMessage;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The relationships that should always be loaded.
     * Setting to empty array to prevent automatic eager loading that could cause loops.
     */
    protected $with = [];

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'telegram_user_id',
        'telegram_username',
        'telegram_chat_id',
        'telegram_link_code',
        'telegram_link_expires_at',
        'is_active',
        'is_premium',
        'premium_expires_at',
        'google_id',
        'avatar',
        'cv_data',
    ];

    /**
     * The attributes that should be hidden for serialization.
     * SECURITY: Password and tokens must always be hidden.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'is_active' => 'boolean',
        'is_premium' => 'boolean',
        'premium_expires_at' => 'datetime',
        'email_verified_at' => 'datetime',
        'telegram_link_expires_at' => 'datetime',
        'cv_data' => 'array',
    ];

    /**
     * Send the password reset notification.
     *
     * @param  string  $token
     * @return void
     */
    public function sendPasswordResetNotification($token)
    {
        $baseUrl = config('app.url') ?? url('/');
        $url = $baseUrl . '/reset-password?token=' . $token . '&email=' . urlencode($this->email);
        
        $this->notify(new \App\Notifications\ResetPasswordNotification($url, $this->name));
    }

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

    /**
     * Get posts authored by this user.
     */
    public function posts()
    {
        return $this->hasMany(Post::class, 'author_id');
    }

    /**
     * Get post likes by this user.
     */
    public function postLikes()
    {
        return $this->hasMany(PostLike::class);
    }

    /**
     * Get post comments by this user.
     */
    public function postComments()
    {
        return $this->hasMany(PostComment::class);
    }

    /**
     * Check if user can publish posts (Admin, Encoder, or Teacher).
     */
    public function canPublishPosts(): bool
    {
        return in_array($this->role, ['admin', 'encoder', 'teacher']);
    }

    /**
     * Check if user can create questions (Admin, Encoder, or Teacher).
     */
    public function canCreateQuestions(): bool
    {
        return in_array($this->role, ['admin', 'encoder', 'teacher']);
    }

    /**
     * Check if user can create scholarships (Admin or Encoder).
     */
    public function canCreateScholarships(): bool
    {
        return in_array($this->role, ['admin', 'encoder']);
    }

    /**
     * Check if user is a teacher.
     */
    public function isTeacher(): bool
    {
        return $this->role === 'teacher';
    }

    /**
     * Check if user can create exams (Admin, Encoder, or Teacher).
     */
    public function canManageExams(): bool
    {
        return in_array($this->role, ['admin', 'encoder', 'teacher']);
    }

    /**
     * Check if user can import students for exams (Teacher or Admin).
     */
    public function canImportStudents(): bool
    {
        return in_array($this->role, ['admin', 'teacher']);
    }

    /**
     * Check if user can view student results (Teacher, Admin, or Encoder).
     */
    public function canViewStudentResults(): bool
    {
        return in_array($this->role, ['admin', 'encoder', 'teacher']);
    }

    /**
     * Get subscription payments for this user.
     */
    public function subscriptionPayments()
    {
        return $this->hasMany(SubscriptionPayment::class);
    }

    /**
     * Get subscriptions for this user.
     */
    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }

    /**
     * Get active subscription for this user.
     */
    public function activeSubscription()
    {
        return $this->hasOne(Subscription::class)
            ->where('status', 'active')
            ->where('end_date', '>', now())
            ->latest('end_date');
    }

    /**
     * Get the notifications for the user.
     */
    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    /**
     * Get the job preferences for the user.
     */
    public function jobPreferences()
    {
        return $this->hasMany(JobPreference::class);
    }

    /**
     * Get students registered by this teacher.
     */
    public function teacherStudents()
    {
        return $this->hasMany(TeacherStudent::class, 'teacher_id');
    }

    /**
     * Get teachers this student is registered with.
     */
    public function studentTeachers()
    {
        return $this->hasMany(TeacherStudent::class, 'student_id');
    }

    /**
     * Get exam assignments for this student.
     */
    public function examAssignments()
    {
        return $this->hasMany(ExamStudent::class, 'student_id');
    }

    /**
     * Check if user has linked their Telegram account.
     */
    public function hasLinkedTelegram(): bool
    {
        return !empty($this->telegram_user_id) || !empty($this->telegram_chat_id);
    }

    /**
     * Generate a new 6-digit Telegram link code.
     */
    public function generateTelegramLinkCode(): string
    {
        $code = str_pad(random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
        
        $this->update([
            'telegram_link_code' => $code,
            'telegram_link_expires_at' => now()->addMinutes(30),
        ]);

        return $code;
    }
}
 