<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'activity_type',
        'reference_id',
        'description',
        'activity_description',
        'ip_address',
        'user_agent',
        'session_id',
        'duration_seconds',
        'metadata',
    ];

    protected $casts = [
        'reference_id' => 'integer',
        'duration_seconds' => 'integer',
        'metadata' => 'array',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}
