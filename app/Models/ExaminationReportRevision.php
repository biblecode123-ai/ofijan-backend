<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Immutable snapshot of a report revision, written when a correction supersedes it. */
class ExaminationReportRevision extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'report_id',
        'revision_number',
        'snapshot',
        'created_by',
        'created_at',
    ];

    protected $casts = [
        'snapshot' => 'array',
        'created_at' => 'datetime',
    ];

    public function report()
    {
        return $this->belongsTo(ExaminationReport::class, 'report_id');
    }
}
