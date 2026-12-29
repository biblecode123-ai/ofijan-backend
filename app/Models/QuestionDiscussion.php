<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class QuestionDiscussion extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'question_id',
        'user_id',
        'parent_id',
        'body',
        'category',
        'status',
        'is_pinned',
        'is_official_answer',
    ];

    protected $casts = [
        'is_pinned' => 'boolean',
        'is_official_answer' => 'boolean',
    ];

    public function question()
    {
        return $this->belongsTo(Question::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function replies()
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function votes()
    {
        return $this->hasMany(QuestionDiscussionVote::class, 'discussion_id');
    }

    public function reports()
    {
        return $this->hasMany(QuestionDiscussionReport::class, 'discussion_id');
    }
}
