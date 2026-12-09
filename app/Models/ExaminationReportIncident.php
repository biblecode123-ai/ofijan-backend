<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A single incident inside a report. Suspected cheating is stored as an
 * allegation (is_allegation_only = true) unless the committee decides
 * otherwise; nothing here confirms misconduct by itself.
 */
class ExaminationReportIncident extends Model
{
    public const CATEGORIES = [
        'late_arrival',
        'unauthorized_material',
        'communication',
        'technology',
        'disruption',
        'misconduct_allegation',
        'other',
    ];

    protected $fillable = [
        'report_id',
        'category',
        'student_id',
        'occurred_at',
        'description',
        'action_taken',
        'severity',
        'is_allegation_only',
    ];

    protected $casts = [
        'occurred_at' => 'datetime',
        'is_allegation_only' => 'boolean',
    ];

    public function report()
    {
        return $this->belongsTo(ExaminationReport::class, 'report_id');
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function attachments()
    {
        return $this->hasMany(ExaminationReportAttachment::class, 'incident_id');
    }
}
