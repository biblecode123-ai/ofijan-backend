<?php

namespace App\Models;

use App\Traits\DeltaSyncable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExamAttempt extends Model
{
    use HasFactory, SoftDeletes, DeltaSyncable;

    protected $fillable = [
        'student_id',
        'exam_id',
        'exam_mode_id',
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
        'deleted_at' => 'datetime',
    ];

    /**
     * Get the columns to sync for delta sync.
     * Only returns essential columns to minimize data transfer.
     */
    public function getSyncColumns(): array
    {
        return [
            'id',
            'student_id',
            'exam_id',
            'exam_mode_id',
            'score',
            'start_time',
            'end_time',
            'status',
            'total_questions',
            'correct_answers',
            'wrong_answers',
            'skipped_answers',
            'time_taken',
            'created_at',
            'updated_at',
        ];
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    /**
     * Get the exam mode (study, test, gaming, real_state).
     */
    public function examMode()
    {
        return $this->belongsTo(ExamMode::class, 'exam_mode_id');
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
