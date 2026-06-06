<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudyPlanTask extends Model
{
    use HasFactory;

    protected $fillable = [
        'study_plan_id',
        'study_plan_target_id',
        'title',
        'description',
        'scheduled_date',
        'start_time',
        'end_time',
        'status',
        'order',
    ];

    protected $casts = [
        'scheduled_date' => 'date',
        'order'          => 'integer',
    ];

    public function studyPlan(): BelongsTo
    {
        return $this->belongsTo(StudyPlan::class);
    }

    public function target(): BelongsTo
    {
        return $this->belongsTo(StudyPlanTarget::class, 'study_plan_target_id');
    }

    public function notifications()
    {
        return $this->hasMany(StudyPlanNotification::class);
    }
}
