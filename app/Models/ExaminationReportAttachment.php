<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Supporting evidence file uploaded with a report or incident. */
class ExaminationReportAttachment extends Model
{
    protected $fillable = [
        'report_id',
        'incident_id',
        'uploaded_by',
        'original_name',
        'stored_path',
        'mime_type',
        'size_bytes',
        'checksum',
    ];

    public function report()
    {
        return $this->belongsTo(ExaminationReport::class, 'report_id');
    }

    public function incident()
    {
        return $this->belongsTo(ExaminationReportIncident::class, 'incident_id');
    }
}
