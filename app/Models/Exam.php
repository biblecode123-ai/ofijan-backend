<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    use HasFactory;

    protected $fillable = [
        'exam_title',
        'category_id',
        'exam_type',
        'total_time',
        'points_per_question',
        'created_by',
    ];

    protected $casts = [
        'total_time' => 'integer',
        'points_per_question' => 'integer',
    ];

    public function category()
    {
        return $this->belongsTo(ExamCategory::class, 'category_id');
    }


    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function examQuestions()
    {
        return $this->hasMany(ExamQuestion::class, 'exam_id');
    }

    public function examAttempts()
    {
        return $this->hasMany(ExamAttempt::class, 'exam_id');
    }
}
