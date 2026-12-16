<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** One question inside an AI review batch. */
class QuestionReviewItem extends Model
{
    public const ACTION_UPDATE = 'update';
    public const ACTION_FLAG = 'flag';
    public const ACTION_KEEP = 'keep';
    public const ACTIONS = [self::ACTION_UPDATE, self::ACTION_FLAG, self::ACTION_KEEP];

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_SKIPPED = 'skipped';
    public const STATUS_FLAGGED = 'flagged';
    public const STATUS_INVALID = 'invalid';

    protected $table = 'question_review_items';

    protected $fillable = [
        'batch_id', 'question_id', 'action', 'status', 'revision_id', 'base_revision_id', 'base_content_hash',
        'is_stale', 'changed_fields', 'places', 'quality_flags', 'confidence', 'note', 'errors', 'warnings',
        'review_note', 'reviewed_by', 'reviewed_at',
    ];

    protected $casts = [
        'batch_id' => 'integer',
        'question_id' => 'integer',
        'revision_id' => 'integer',
        'base_revision_id' => 'integer',
        'is_stale' => 'boolean',
        'changed_fields' => 'array',
        'places' => 'array',
        'quality_flags' => 'array',
        'confidence' => 'float',
        'errors' => 'array',
        'warnings' => 'array',
        'reviewed_at' => 'datetime',
    ];

    public function batch()
    {
        return $this->belongsTo(QuestionReviewBatch::class, 'batch_id');
    }

    public function revision()
    {
        return $this->belongsTo(QuestionRevision::class, 'revision_id');
    }

    public function question()
    {
        return $this->belongsTo(Question::class);
    }
}
