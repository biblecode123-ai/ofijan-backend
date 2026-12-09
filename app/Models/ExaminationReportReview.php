<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** One review action on a report, kept as permanent history. */
class ExaminationReportReview extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'report_id',
        'reviewer_id',
        'reviewer_capacity',
        'action',
        'comments',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function report()
    {
        return $this->belongsTo(ExaminationReport::class, 'report_id');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }
}
