<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TelegramDailyChallengeAnswer extends Model
{
    protected $fillable = [
        'telegram_daily_post_question_id', 'question_id', 'user_id', 'telegram_user_id',
        'selected_option_id', 'is_correct', 'status', 'answered_at', 'expires_at',
        'client_request_id', 'source', 'counts_for_mastery',
    ];

    protected $casts = [
        'answered_at' => 'datetime',
        'expires_at' => 'datetime',
        'is_correct' => 'boolean',
        'counts_for_mastery' => 'boolean',
    ];

    public function postQuestion()
    {
        return $this->belongsTo(TelegramDailyPostQuestion::class, 'telegram_daily_post_question_id');
    }

    public function question()
    {
        return $this->belongsTo(Question::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
