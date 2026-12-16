<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * One saved version of a question's content. The snapshot is encrypted at
 * rest and hidden from array/JSON output unless made visible on purpose.
 */
class QuestionRevision extends Model
{
    public const STATUS_ORIGINAL = 'original';
    public const STATUS_PROPOSED = 'proposed';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_SKIPPED = 'skipped';
    public const STATUS_SUPERSEDED = 'superseded';

    protected $table = 'question_revisions';

    protected $fillable = [
        'question_id',
        'revision_number',
        'status',
        'source',
        'batch_id',
        'reason',
        'content_hash',
        'snapshot',
        'changed_fields',
        'submitted_by',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'question_id' => 'integer',
        'revision_number' => 'integer',
        'batch_id' => 'integer',
        'snapshot' => 'encrypted:array',
        'changed_fields' => 'array',
        'reviewed_at' => 'datetime',
    ];

    protected $hidden = ['snapshot'];

    public function question()
    {
        return $this->belongsTo(Question::class);
    }
}
