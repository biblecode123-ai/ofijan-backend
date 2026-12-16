<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** One uploaded AI review package for one department. */
class QuestionReviewBatch extends Model
{
    public const STATUS_IN_REVIEW = 'in_review';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';

    protected $table = 'question_review_batches';

    protected $fillable = [
        'department_id', 'batch_code', 'package_id', 'file_checksum', 'file_name', 'source', 'status',
        'total_items', 'unchanged_items', 'error_items', 'warning_items', 'stale_items', 'pending_items',
        'approved_items', 'rejected_items', 'skipped_items', 'flagged_items', 'uploaded_by', 'completed_at',
    ];

    protected $casts = [
        'department_id' => 'integer',
        'total_items' => 'integer',
        'unchanged_items' => 'integer',
        'error_items' => 'integer',
        'warning_items' => 'integer',
        'stale_items' => 'integer',
        'pending_items' => 'integer',
        'approved_items' => 'integer',
        'rejected_items' => 'integer',
        'skipped_items' => 'integer',
        'flagged_items' => 'integer',
        'completed_at' => 'datetime',
    ];

    public function items()
    {
        return $this->hasMany(QuestionReviewItem::class, 'batch_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
}
