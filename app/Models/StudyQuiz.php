<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudyQuiz extends Model
{
    use HasFactory;

    protected $fillable = [
        'study_plan_task_id',
        'recommendation_id',
        'student_id',
        'size',
        'question_ids',
        'score',
        'status',
    ];

    protected $casts = [
        'question_ids' => 'array',
    ];

    public function task()
    {
        return $this->belongsTo(StudyPlanTask::class, 'study_plan_task_id');
    }

    public function recommendation()
    {
        return $this->belongsTo(StudentRecommendation::class, 'recommendation_id');
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function answers()
    {
        return $this->hasMany(StudyQuizAnswer::class);
    }
}
