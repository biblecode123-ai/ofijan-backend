<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Departmental approval record for a teacher-created examination.
 *
 * The absence of a row means "not submitted yet"; exam_approval_events keeps
 * the full audit trail of submissions and decisions.
 */
class ExamApproval extends Model
{
    public const STATUS_SUBMITTED = 'submitted';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'exam_id',
        'department_id',
        'status',
        'submitted_by',
        'submitted_at',
        'decided_by',
        'decided_at',
        'remarks',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'decided_at' => 'datetime',
    ];

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function submitter()
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function decider()
    {
        return $this->belongsTo(User::class, 'decided_by');
    }

    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }
}
