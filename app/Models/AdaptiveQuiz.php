<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdaptiveQuiz extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'study_plan_task_id',
        'size',
        'score',
        'status',
        'weak_topics',
        'topic_distribution',
        'metadata',
    ];

    protected $casts = [
        'weak_topics' => 'array',
        'topic_distribution' => 'array',
        'metadata' => 'array',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function task()
    {
        return $this->belongsTo(StudyPlanTask::class, 'study_plan_task_id');
    }

    public function answers()
    {
        return $this->hasMany(StudyQuizAnswer::class);
    }
}
