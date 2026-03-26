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
        'quiz_id',
        'score',
        'rank',
        'time_taken',
        'leaderboard_type',
        'accuracy_rate',
        'mode',
        'correct_answers',
        'total_questions',
        'wrong_answers',
        'skipped_answers',
        'period_start',
        'period_end',
        'participation_count',
        'average_score',
    ];

    protected $casts = [
        'score' => 'decimal:2',
        'rank' => 'integer',
        'time_taken' => 'integer',
        'accuracy_rate' => 'decimal:2',
        'deleted_at' => 'datetime',
        'period_start' => 'date',
        'period_end' => 'date',
        'participation_count' => 'integer',
        'average_score' => 'decimal:2',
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

    /**
     * Get the period start date based on leaderboard type.
     */
    public function getPeriodStartDate(): ?\Carbon\Carbon
    {
        if ($this->period_start) {
            return \Carbon\Carbon::parse($this->period_start);
        }

        $now = now();
        switch ($this->leaderboard_type) {
            case 'daily':
                return $now->copy()->startOfDay();
            case 'weekly':
                return $now->copy()->startOfWeek();
            case 'monthly':
                return $now->copy()->startOfMonth();
            case 'yearly':
                return $now->copy()->startOfYear();
            case 'lifetime':
                return null;
            default:
                return $now->copy()->startOfDay();
        }
    }

    /**
     * Get the period end date based on leaderboard type.
     */
    public function getPeriodEndDate(): ?\Carbon\Carbon
    {
        if ($this->period_end) {
            return \Carbon\Carbon::parse($this->period_end);
        }

        $now = now();
        switch ($this->leaderboard_type) {
            case 'daily':
                return $now->copy()->endOfDay();
            case 'weekly':
                return $now->copy()->endOfWeek();
            case 'monthly':
                return $now->copy()->endOfMonth();
            case 'yearly':
                return $now->copy()->endOfYear();
            case 'lifetime':
                return null;
            default:
                return $now->copy()->endOfDay();
        }
    }

    /**
     * Scope to filter by leaderboard type.
     */
    public function scopeByType($query, string $type)
    {
        return $query->where('leaderboard_type', $type);
    }

    /**
     * Scope to filter by date range.
     */
    public function scopeInPeriod($query, \Carbon\Carbon $start, \Carbon\Carbon $end = null)
    {
        if ($end) {
            return $query->whereBetween('created_at', [$start, $end]);
        }
        return $query->where('created_at', '>=', $start);
    }
}
