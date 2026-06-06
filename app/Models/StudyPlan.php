<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudyPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'purpose',
        'department_id',
        'stream',
        'exam_date',
        'status',
    ];

    protected $casts = [
        'exam_date' => 'date',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function targets(): HasMany
    {
        return $this->hasMany(StudyPlanTarget::class);
    }

    public function availabilities(): HasMany
    {
        return $this->hasMany(StudyPlanAvailability::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(StudyPlanTask::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(StudyPlanNotification::class);
    }
}
