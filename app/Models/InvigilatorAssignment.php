<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * One teacher supervising one section of one examination.
 *
 * Removal never hard-deletes: the row is marked removed + soft-deleted and an
 * invigilator_assignment_events record preserves who removed it and why.
 */
class InvigilatorAssignment extends Model
{
    use SoftDeletes;

    public const STATUS_ACTIVE = 'active';
    public const STATUS_REMOVED = 'removed';

    protected $fillable = [
        'exam_id',
        'exam_section_id',
        'invigilator_id',
        'assigned_by',
        'assigned_at',
        'status',
        'removal_reason',
        'removed_by',
        'removed_at',
        'notes',
    ];

    protected $casts = [
        'assigned_at' => 'datetime',
        'removed_at' => 'datetime',
    ];

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

    public function section()
    {
        return $this->belongsTo(ExamSection::class, 'exam_section_id');
    }

    public function invigilator()
    {
        return $this->belongsTo(User::class, 'invigilator_id');
    }

    public function assignedBy()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function removedBy()
    {
        return $this->belongsTo(User::class, 'removed_by');
    }

    public function reports()
    {
        return $this->hasMany(ExaminationReport::class, 'assignment_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }
}
