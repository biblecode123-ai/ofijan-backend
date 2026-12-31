<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentWeeklyReportQuestion extends Model
{
    protected $fillable = [
        'weekly_report_id', 'attempt_id', 'question_id', 'question_order',
        'exam_name', 'attempted_at', 'result', 'time_spent_seconds',
        'tags', 'question_snapshot',
    ];

    protected $casts = [
        'attempted_at' => 'datetime',
        'question_order' => 'integer',
        'time_spent_seconds' => 'integer',
        'tags' => 'array',
        'question_snapshot' => 'encrypted:array',
    ];

    public function report(): BelongsTo
    {
        return $this->belongsTo(StudentWeeklyReport::class, 'weekly_report_id');
    }
}
