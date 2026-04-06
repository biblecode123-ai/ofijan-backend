<?php

namespace App\Models;

use App\Traits\DeltaSyncable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * App\Models\ExamAttempt
 *
 * @property int $id
 * @property int|null $student_id
 * @property string|null $session_id
 * @property int $exam_id
 * @property int|null $exam_mode_id
 * @property string|null $score
 * @property int|null $correct_answers
 * @property int|null $wrong_answers
 * @property int|null $skipped_answers
 * @property int|null $time_taken
 * @property \Illuminate\Support\Carbon|null $start_time
 * @property \Illuminate\Support\Carbon|null $end_time
 * @property int $extra_time_used
 * @property bool $time_expired
 * @property string $status
 * @property int|null $total_questions
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\Exam $exam
 * @property-read \App\Models\ExamMode|null $examMode
 * @property-read \App\Models\User|null $student
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\StudentAnswer> $studentAnswers
 * @property-read int|null $student_answers_count
 * @method static \Illuminate\Database\Eloquent\Builder|ExamAttempt newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ExamAttempt newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ExamAttempt onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|ExamAttempt query()
 * @method static \Illuminate\Database\Eloquent\Builder|ExamAttempt since(\Carbon\Carbon $lastSyncTime)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamAttempt whereCorrectAnswers($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamAttempt whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamAttempt whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamAttempt whereEndTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamAttempt whereExamId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamAttempt whereExamModeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamAttempt whereExtraTimeUsed($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamAttempt whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamAttempt whereScore($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamAttempt whereSessionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamAttempt whereSkippedAnswers($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamAttempt whereStartTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamAttempt whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamAttempt whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamAttempt whereTimeExpired($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamAttempt whereTimeTaken($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamAttempt whereTotalQuestions($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamAttempt whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamAttempt whereWrongAnswers($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamAttempt withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|ExamAttempt withoutTrashed()
 * @mixin \Eloquent
 */
class ExamAttempt extends Model
{
    use HasFactory, SoftDeletes, DeltaSyncable;

    protected $fillable = [
        'student_id',
        'exam_id',
        'exam_mode_id',
        'score',
        'start_time',
        'end_time',
        'session_id',
        'extra_time_used',
        'time_expired',
        'status',
        'total_questions',
        'correct_answers',
        'wrong_answers',
        'skipped_answers',
        'time_taken',
    ];

    protected $casts = [
        'score' => 'decimal:2',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'extra_time_used' => 'integer',
        'time_expired' => 'boolean',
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
            'exam_mode_id',
            'score',
            'start_time',
            'end_time',
            'status',
            'total_questions',
            'correct_answers',
            'wrong_answers',
            'skipped_answers',
            'time_taken',
            'created_at',
            'updated_at',
        ];
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    /**
     * Get the exam mode (study, test, gaming, real_state).
     */
    public function examMode()
    {
        return $this->belongsTo(ExamMode::class, 'exam_mode_id');
    }

    public function exam()
    {
        return $this->belongsTo(Exam::class, 'exam_id');
    }

    public function studentAnswers()
    {
        return $this->hasMany(StudentAnswer::class, 'attempt_id');
    }
}
