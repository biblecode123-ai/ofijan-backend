<?php

namespace App\Models;

use App\Traits\DeltaSyncable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * App\Models\Leaderboard
 *
 * @property int $id
 * @property int|null $exam_id
 * @property int $student_id
 * @property string $score
 * @property int $correct_answers
 * @property int $wrong_answers
 * @property int $skipped_answers
 * @property \Illuminate\Support\Carbon|null $period_start
 * @property \Illuminate\Support\Carbon|null $period_end
 * @property int $participation_count
 * @property string|null $average_score
 * @property int $total_questions
 * @property int $rank
 * @property int $time_taken
 * @property string|null $leaderboard_type
 * @property string|null $mode
 * @property string|null $accuracy_rate
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property int|null $quiz_id
 * @property-read \App\Models\Exam|null $exam
 * @property-read \App\Models\User $student
 * @method static \Illuminate\Database\Eloquent\Builder|Leaderboard byType(string $type)
 * @method static \Illuminate\Database\Eloquent\Builder|Leaderboard inPeriod(\Carbon\Carbon $start, ?\Carbon\Carbon $end = null)
 * @method static \Illuminate\Database\Eloquent\Builder|Leaderboard newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Leaderboard newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Leaderboard onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Leaderboard query()
 * @method static \Illuminate\Database\Eloquent\Builder|Leaderboard since(\Carbon\Carbon $lastSyncTime)
 * @method static \Illuminate\Database\Eloquent\Builder|Leaderboard whereAccuracyRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Leaderboard whereAverageScore($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Leaderboard whereCorrectAnswers($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Leaderboard whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Leaderboard whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Leaderboard whereExamId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Leaderboard whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Leaderboard whereLeaderboardType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Leaderboard whereMode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Leaderboard whereParticipationCount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Leaderboard wherePeriodEnd($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Leaderboard wherePeriodStart($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Leaderboard whereQuizId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Leaderboard whereRank($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Leaderboard whereScore($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Leaderboard whereSkippedAnswers($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Leaderboard whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Leaderboard whereTimeTaken($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Leaderboard whereTotalQuestions($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Leaderboard whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Leaderboard whereWrongAnswers($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Leaderboard withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Leaderboard withoutTrashed()
 * @mixin \Eloquent
 */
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
        'total_points',
        'points_earned',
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
