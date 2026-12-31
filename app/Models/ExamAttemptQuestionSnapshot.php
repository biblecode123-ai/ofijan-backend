<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExamAttemptQuestionSnapshot extends Model
{
    protected $table = 'exam_attempt_question_snapshots';

    protected $fillable = [
        'attempt_id',
        'question_id',
        'question_revision_id',
        'question_order',
        'points',
        'course_id',
        'chapter_id',
        'topic_id',
        'sub_topic_id',
        'bloom_level',
        'difficulty',
        'answer_status',
        'snapshot_source',
        'content_snapshot',
        'shown_at',
        'time_spent_seconds',
        'time_tracking_updated_at',
    ];

    protected $casts = [
        'attempt_id' => 'integer',
        'question_id' => 'integer',
        'question_revision_id' => 'integer',
        'question_order' => 'integer',
        'points' => 'integer',
        'time_spent_seconds' => 'integer',
        'shown_at' => 'datetime',
        'time_tracking_updated_at' => 'datetime',
        'content_snapshot' => 'encrypted:array',
        'course_id' => 'integer',
        'chapter_id' => 'integer',
        'topic_id' => 'integer',
        'sub_topic_id' => 'integer',
    ];

    public function attempt(): BelongsTo
    {
        return $this->belongsTo(ExamAttempt::class, 'attempt_id');
    }
}
