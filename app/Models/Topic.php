<?php

namespace App\Models;

use App\Models\ExamCategory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Topic extends Model
{
    use HasFactory;

    protected $fillable = [
        'topic_name',
        'category_id',
        'subject',
    ];

    protected $casts = [
        'prerequisites' => 'array',
        'learning_objectives' => 'array',
        'tags' => 'array',
        'metadata' => 'array',
        'is_active' => 'boolean',
    ];

    public function questions()
    {
        return $this->hasMany(Question::class, 'topic_id');
    }

    public function category()
    {
        return $this->belongsTo(ExamCategory::class, 'category_id');
    }

    public function dailyQuizzes()
    {
        return $this->hasMany(DailyQuiz::class, 'topic_id');
    }
    
    // Accessor for tag_count
    public function getTagCountAttribute()
    {
        return is_array($this->tags) ? count($this->tags) : 0;
    }
    
    // Accessor for prerequisite_count
    public function getPrerequisiteCountAttribute()
    {
        return is_array($this->prerequisites) ? count($this->prerequisites) : 0;
    }
    
    // Accessor for learning_objective_count
    public function getLearningObjectiveCountAttribute()
    {
        return is_array($this->learning_objectives) ? count($this->learning_objectives) : 0;
    }
}
