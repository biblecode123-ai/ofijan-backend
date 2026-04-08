<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * App\Models\ExamStudent
 *
 * @property int $id
 * @property int $exam_id
 * @property int $student_id
 * @property int $assigned_by
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\User $assignedBy
 * @property-read \App\Models\Exam $exam
 * @property-read \App\Models\User $student
 * @method static \Illuminate\Database\Eloquent\Builder|ExamStudent newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ExamStudent newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ExamStudent query()
 * @method static \Illuminate\Database\Eloquent\Builder|ExamStudent whereAssignedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamStudent whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamStudent whereExamId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamStudent whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamStudent whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamStudent whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamStudent whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class ExamStudent extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'exam_id',
        'student_id',
        'assigned_by',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function exam()
    {
        return $this->belongsTo(Exam::class, 'exam_id');
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function assignedBy()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }
}
