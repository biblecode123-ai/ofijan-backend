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
    ];

    protected $hidden = [
        'password',
    ];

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
}
