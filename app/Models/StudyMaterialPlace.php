<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** A curriculum place (course › chapter › topic › subtopic) a short note covers. */
class StudyMaterialPlace extends Model
{
    public const ROLE_PRIMARY = 'primary';
    public const ROLE_SECONDARY = 'secondary';

    protected $guarded = ['id'];

    public function material()
    {
        return $this->belongsTo(StudyMaterial::class, 'study_material_id');
    }

    public static function keyFor(int $courseId, ?int $chapterId, ?int $topicId, ?int $subTopicId): string
    {
        return implode('-', [$courseId, $chapterId ?: 0, $topicId ?: 0, $subTopicId ?: 0]);
    }
}
