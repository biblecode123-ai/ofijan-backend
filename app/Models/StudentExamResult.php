<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Model;

class StudentExamResult extends Model
{
    protected $fillable = [
        'student_id', 'exam_name', 'exam_date', 'score', 'max_score', 'consent', 'source',
    ];

    protected $casts = [
        'exam_date' => 'date',
        'score' => 'float',
        'max_score' => 'float',
        'consent' => 'boolean',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}
