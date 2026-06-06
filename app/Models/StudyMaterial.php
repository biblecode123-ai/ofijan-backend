<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudyMaterial extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'type', // 'blueprint', 'short_note', 'book', 'other'
        'file_path',
        'original_filename',
        'file_extension',
        'file_size',
        'department_id',
        'course_id',
        'chapter_id',
        'topic_id',
        'sub_topic_id',
        'content',
        'created_by',
        'is_active',
        'download_count',
        'view_count',
        'rating',
        'is_recommended',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_recommended' => 'boolean',
            'rating' => 'decimal:2',
        ];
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
}
