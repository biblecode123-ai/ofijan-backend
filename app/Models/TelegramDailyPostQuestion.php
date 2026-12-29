<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TelegramDailyPostQuestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'telegram_daily_post_id',
        'question_id',
        'question_revision_id',
        'question_order',
        'mode',
        'sent_at',
        'telegram_message_id',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
    ];

    public function post()
    {
        return $this->belongsTo(TelegramDailyPost::class, 'telegram_daily_post_id');
    }

    public function question()
    {
        return $this->belongsTo(Question::class);
    }
}
