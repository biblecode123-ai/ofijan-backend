<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Topic extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'chapter_id',
        'topic_name',
        'order_index',
        'description',
        'learning_objectives',
        'is_active',
        'sort_order',
        'source_number',
    ];

    protected $appends = ['name'];

    protected $casts = [
        'prerequisites' => 'array',
        'learning_objectives' => 'array',
        'tags' => 'array',
        'metadata' => 'array',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
        'order_index' => 'integer',
    ];

    public function getNameAttribute()
    {
        return $this->topic_name;
    }

    public function questions()
    {
        return $this->hasMany(Question::class, 'topic_id');
    }

    public function chapter()
    {
        return $this->belongsTo(Chapter::class);
    }

    public function subtopics()
    {
        return $this->hasMany(SubTopic::class)->orderBy('sort_order');
    }

    public function studyMaterials()
    {
        return $this->hasMany(StudyMaterial::class);
    }

    public function getQuestionCountAttribute()
    {
        return $this->questions()->count();
    }

    public function category()
    {
        return $this->belongsTo(ExamCategory::class);
    }

    public function getTagCountAttribute()
    {
        return is_array($this->tags) ? count($this->tags) : 0;
    }

    public function getPrerequisiteCountAttribute()
    {
        return is_array($this->prerequisites) ? count($this->prerequisites) : 0;
    }

    public function getLearningObjectiveCountAttribute()
    {
        return is_array($this->learning_objectives) ? count($this->learning_objectives) : 0;
    }

    public function getDifficultyLevelLabel(): string
    {
        return [
            'beginner' => 'Beginner',
            'intermediate' => 'Intermediate',
            'advanced' => 'Advanced',
        ][$this->difficulty_level] ?? 'Not Specified';
    }

    public function getEstimatedHoursFormatted(): string
    {
        if (!$this->estimated_hours) return 'Not specified';
        return $this->estimated_hours == 1 ? '1 hour' : $this->estimated_hours . ' hours';
    }

    public function getDescriptionPreview(): string
    {
        if (!$this->description) return 'No description available';
        return mb_strlen($this->description) > 150
            ? mb_substr($this->description, 0, 150) . '...'
            : $this->description;
    }

    public function getTopicCompleteness(): float
    {
        $fields = [
            $this->description,
            $this->difficulty_level,
            $this->estimated_hours,
            $this->prerequisites,
            $this->learning_objectives,
            $this->tags,
            $this->is_active,
            $this->metadata,
        ];
        $filled = count(array_filter($fields, fn ($value) => !empty($value)));
        return round(($filled / count($fields)) * 100, 2);
    }

    public function getTopicSummary(): array
    {
        return [
            'topic_name' => $this->topic_name,
            'difficulty_level' => $this->getDifficultyLevelLabel(),
            'estimated_hours' => $this->getEstimatedHoursFormatted(),
            'tag_count' => $this->tag_count,
            'completeness' => $this->getTopicCompleteness() . '%',
            'is_active' => $this->is_active ? 'Active' : 'Inactive',
        ];
    }

}
