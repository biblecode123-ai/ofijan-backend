<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Model;

class ShortNoteEvent extends Model
{
    protected $fillable = [
        'user_id', 'study_material_id', 'chapter_id', 'topic_id',
        'event_type', 'progress_percent', 'meta', 'occurred_at',
    ];

    protected $casts = [
        'meta' => 'array',
        'progress_percent' => 'integer',
        'occurred_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function studyMaterial()
    {
        return $this->belongsTo(StudyMaterial::class);
    }
}
