<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudySession extends Model
{
    use HasFactory;

    protected $fillable = [
        'study_plan_task_id',
        'started_at',
        'ended_at',
        'actual_minutes',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
        'actual_minutes' => 'integer',
    ];

    public function task()
    {
        return $this->belongsTo(StudyPlanTask::class, 'study_plan_task_id');
    }
}
