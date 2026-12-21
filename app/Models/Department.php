<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Department extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'abbreviation',
        'college_id',
        'exam_category_id',
        'description',
    ];

    public function college()
    {
        return $this->belongsTo(College::class);
    }

    public function examCategory()
    {
        return $this->belongsTo(ExamCategory::class);
    }

    /**
     * Adds `courses_count`: the department's curriculum courses, counted from
     * the course_department pivot (the same link the curriculum and blueprint
     * pages use), excluding courses marked deleted.
     */
    public function scopeWithCourseCount($query)
    {
        return $query->withCount(['courses as courses_count' => fn ($q) => $q->whereNull('courses.deleted_at')]);
    }

    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'course_department')
            ->withPivot([
                'year_level',
                'semester',
                'ects',
                'course_category',
                'contact_hours',
                'lecture_hours',
                'tutorial_hours',
                'prerequisites_source_text',
                'curriculum_edition',
                'source_document',
                'source_pages',
            ])
            ->withTimestamps();
    }

    public function exams()
    {
        return $this->hasMany(Exam::class);
    }

    public function blueprints()
    {
        return $this->hasMany(Blueprint::class);
    }

    public function studyMaterials()
    {
        return $this->hasMany(StudyMaterial::class);
    }

    public function telegramSetting()
    {
        return $this->hasOne(DepartmentTelegramSetting::class);
    }
}
