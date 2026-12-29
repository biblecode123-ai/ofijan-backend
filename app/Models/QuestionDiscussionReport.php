<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuestionDiscussionReport extends Model
{
    protected $fillable = [
        'discussion_id',
        'reported_by',
        'reason',
        'details',
        'status',
        'reviewed_by',
        'reviewed_at',
        'admin_notes',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    public function discussion()
    {
        return $this->belongsTo(QuestionDiscussion::class, 'discussion_id');
    }

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reported_by');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
