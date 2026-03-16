<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamAttempt extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'exam_id',
        'mode',
        'score',
        'start_time',
        'end_time',
        'session_id',
        'extra_time_used',
        'time_expired',
        'status',
        'total_questions',
        'correct_answers',
        'wrong_answers',
        'skipped_answers',
        'time_taken',
    ];

    protected $casts = [
        'score' => 'decimal:2',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'extra_time_used' => 'integer',
        'time_expired' => 'boolean',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function exam()
    {
        return $this->belongsTo(Exam::class, 'exam_id');
    }

    public function studentAnswers()
    {
        return $this->hasMany(StudentAnswer::class, 'attempt_id');
    }
}
