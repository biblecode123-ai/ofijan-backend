<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Explicit exam → student assignment (table exam_students).
 *
 * Created by the teacher workflow and consulted by the Real Exam
 * lifecycle gate: a student may only start a teacher-governed exam
 * while an ACTIVE row exists for them. The unique (exam_id, student_id)
 * pair makes duplicate assignments impossible at the database level.
 *
 * NOTE: this model file was missing from the repository even though the
 * migration and every controller reference exist — the legacy assignment
 * endpoints fatalled with "Class not found" without it.
 */
class ExamStudent extends Model
{
    protected $table = 'exam_students';

    protected $fillable = [
        'exam_id',
        'student_id',
        'assigned_by',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function exam()
    {
        return $this->belongsTo(Exam::class, 'exam_id');
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function assignedBy()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }
}
