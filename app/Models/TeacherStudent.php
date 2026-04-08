<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * App\Models\TeacherStudent
 *
 * @property int $id
 * @property int $teacher_id
 * @property int $student_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\User $student
 * @property-read \App\Models\User $teacher
 * @method static \Illuminate\Database\Eloquent\Builder|TeacherStudent newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TeacherStudent newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TeacherStudent query()
 * @method static \Illuminate\Database\Eloquent\Builder|TeacherStudent whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TeacherStudent whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TeacherStudent whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TeacherStudent whereTeacherId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TeacherStudent whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class TeacherStudent extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'teacher_id',
        'student_id',
    ];

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}
