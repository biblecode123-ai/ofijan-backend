<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * One place in the curriculum that a question belongs to. See the
 * question_curriculum_mappings migration for the meaning of each column.
 */
class QuestionCurriculumMapping extends Model
{
    public const ROLE_PRIMARY = 'primary';
    public const ROLE_SECONDARY = 'secondary';

    public const STATUS_SUGGESTED = 'suggested';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_REMOVED = 'removed';

    public const STATUSES = [self::STATUS_SUGGESTED, self::STATUS_APPROVED, self::STATUS_REJECTED, self::STATUS_REMOVED];

    protected $table = 'question_curriculum_mappings';

    protected $fillable = [
        'question_id',
        'department_id',
        'course_id',
        'chapter_id',
        'topic_id',
        'sub_topic_id',
        'location_key',
        'role',
        'status',
        'source',
        'confidence',
        'batch_id',
        'note',
        'created_by',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'question_id' => 'integer',
        'department_id' => 'integer',
        'course_id' => 'integer',
        'chapter_id' => 'integer',
        'topic_id' => 'integer',
        'sub_topic_id' => 'integer',
        'confidence' => 'float',
        'batch_id' => 'integer',
        'reviewed_at' => 'datetime',
    ];

    public static function locationKey($courseId, $chapterId, $topicId, $subTopicId): string
    {
        $n = fn ($v) => $v === null || $v === '' ? 0 : (int) $v;

        return sprintf('c%d:ch%d:t%d:s%d', $n($courseId), $n($chapterId), $n($topicId), $n($subTopicId));
    }

    public function question()
    {
        return $this->belongsTo(Question::class);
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

    public function subTopic()
    {
        return $this->belongsTo(SubTopic::class, 'sub_topic_id');
    }
}
