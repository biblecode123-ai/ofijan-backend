<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * An invigilator's official report for one section of one examination.
 *
 * Lifecycle: draft → submitted → reviewed, with clarification_requested when a
 * Department Head asks for a correction. Corrections never overwrite the
 * original: a new row with revision_number + 1 supersedes it and the previous
 * snapshot is written to examination_report_revisions.
 */
class ExaminationReport extends Model
{
    use SoftDeletes;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_SUBMITTED = 'submitted';
    public const STATUS_REVIEWED = 'reviewed';
    public const STATUS_CLARIFICATION = 'clarification_requested';
    public const STATUS_SUPERSEDED = 'superseded';

    protected $fillable = [
        'exam_id',
        'exam_section_id',
        'invigilator_id',
        'assignment_id',
        'status',
        'revision_number',
        'supersedes_report_id',
        'total_registered',
        'total_present',
        'total_absent',
        'total_late',
        'attendance_notes',
        'started_on_schedule',
        'finished_on_schedule',
        'had_interruptions',
        'interruptions_note',
        'had_technical_problems',
        'technical_note',
        'had_rule_violations',
        'violations_note',
        'suspected_cheating',
        'cheating_note',
        'other_unusual_events',
        'unusual_note',
        'additional_observations',
        'submitted_at',
        'submitted_by',
        'reviewed_by',
        'reviewed_at',
        'review_comments',
        'clarification_request',
        'clarification_requested_at',
    ];

    protected $casts = [
        'revision_number' => 'integer',
        'total_registered' => 'integer',
        'total_present' => 'integer',
        'total_absent' => 'integer',
        'total_late' => 'integer',
        'started_on_schedule' => 'boolean',
        'finished_on_schedule' => 'boolean',
        'had_interruptions' => 'boolean',
        'had_technical_problems' => 'boolean',
        'had_rule_violations' => 'boolean',
        'suspected_cheating' => 'boolean',
        'other_unusual_events' => 'boolean',
        'submitted_at' => 'datetime',
        'reviewed_at' => 'datetime',
        'clarification_requested_at' => 'datetime',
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

    public function assignment()
    {
        return $this->belongsTo(InvigilatorAssignment::class, 'assignment_id');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function incidents()
    {
        return $this->hasMany(ExaminationReportIncident::class, 'report_id');
    }

    public function attachments()
    {
        return $this->hasMany(ExaminationReportAttachment::class, 'report_id');
    }

    public function reviews()
    {
        return $this->hasMany(ExaminationReportReview::class, 'report_id')->orderBy('created_at');
    }

    public function revisions()
    {
        return $this->hasMany(ExaminationReportRevision::class, 'report_id')->orderBy('revision_number');
    }

    public function isDraft(): bool
    {
        return $this->status === self::STATUS_DRAFT;
    }

    public function isSubmitted(): bool
    {
        return in_array($this->status, [self::STATUS_SUBMITTED, self::STATUS_REVIEWED, self::STATUS_CLARIFICATION], true);
    }

    public function scopeCurrent($query)
    {
        return $query->where('status', '!=', self::STATUS_SUPERSEDED);
    }
}
