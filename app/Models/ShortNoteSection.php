<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShortNoteSection extends Model
{
    protected $fillable = [
        'study_material_id', 'chapter_id', 'topic_id', 'subtopic_id',
        'section_type', 'position', 'content', 'status', 'version', 'created_by',
    ];

    protected $casts = [
        'content' => 'array',
        'position' => 'integer',
        'version' => 'integer',
    ];

    public function studyMaterial()
    {
        return $this->belongsTo(StudyMaterial::class);
    }
}
