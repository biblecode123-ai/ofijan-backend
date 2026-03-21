<?php

namespace App\Models;

use App\Traits\DeltaSyncable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Leaderboard extends Model
{
    use HasFactory, SoftDeletes, DeltaSyncable;

    protected $fillable = [
        'student_id',
        'exam_id',
        'score',
        'rank',
        'time_taken',
        'leaderboard_type',
        'accuracy_rate',
        'quiz_id',
        'mode',
        'correct_answers',
        'total_questions',
    ];

    protected $casts = [
        'score' => 'decimal:2',
        'rank' => 'integer',
        'time_taken' => 'integer',
        'accuracy_rate' => 'decimal:2',
        'deleted_at' => 'datetime',
    ];

    /**
     * Get the columns to sync for delta sync.
     * Only returns essential columns to minimize data transfer.
     */
    public function getSyncColumns(): array
    {
        return [
            'id',
            'student_id',
            'exam_id',
            'score',
            'rank',
            'time_taken',
            'leaderboard_type',
            'accuracy_rate',
            'created_at',
            'updated_at',
        ];
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function exam()
    {
        return $this->belongsTo(Exam::class, 'exam_id');
    }
}
