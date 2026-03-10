<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentExamPreference extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'preferred_difficulty',
        'preferred_topics',
        'preferred_time_limit',
        'notification_settings',
    ];

    protected $casts = [
        'preferred_topics' => 'array',
        'notification_settings' => 'array',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}
