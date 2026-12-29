<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuestionDiscussionVote extends Model
{
    protected $fillable = ['discussion_id', 'user_id'];

    public function discussion()
    {
        return $this->belongsTo(QuestionDiscussion::class, 'discussion_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
