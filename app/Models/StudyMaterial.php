<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudyMaterial extends Model
{
    use HasFactory;

    protected $fillable = [
        'parent_material_id',
        'title',
        'description',
        'type', // 'blueprint', 'short_note', 'book', 'other'
        'material_type', // 'pdf', 'doc', 'docx', 'txt', 'image', 'video', 'youtube_link', 'other'
        'youtube_id',
        'file_path',
        'material_url',
        'original_filename',
        'file_extension',
        'file_size',
        'video_duration',
        'department_id',
        'course_id',
        'chapter_id',
        'topic_id',
        'sub_topic_id',
        'content',
        'lesson_blocks',
        'extracted_content',
        'cleaned_content',
        'content_indexed',
        'indexed_at',
        'created_by',
        'is_active',
        'download_count',
        'view_count',
        'total_study_time',
        'rating',
        'is_recommended',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_recommended' => 'boolean',
            'rating' => 'decimal:2',
            'content_indexed' => 'boolean',
            'indexed_at' => 'datetime',
            'lesson_blocks' => 'array',
        ];
    }

    public function parentMaterial()
    {
        return $this->belongsTo(self::class, 'parent_material_id');
    }

    public function childMaterials()
    {
        return $this->hasMany(self::class, 'parent_material_id')->orderBy('id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function chapter()
    {
        return $this->belongsTo(Chapter::class);
    }

    public function topic()
    {
        return $this->belongsTo(Topic::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function subTopic()
    {
        return $this->belongsTo(SubTopic::class, 'sub_topic_id');
    }

    public function studySessions()
    {
        return $this->hasMany(StudySession::class);
    }

    public function analyses()
    {
        return $this->hasMany(StudyMaterialAnalysis::class);
    }
}
