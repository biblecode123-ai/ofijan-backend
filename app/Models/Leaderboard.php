<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Leaderboard extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'exam_id',
        'score',
        'rank',
        'time_taken',
        'leaderboard_type',
        'accuracy_rate',
    ];

    protected $casts = [
        'score' => 'decimal:2',
        'rank' => 'integer',
        'time_taken' => 'integer',
        'accuracy_rate' => 'decimal:2',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function exam()
    {
        return $this->belongsTo(Exam::class, 'exam_id');
    }
}
