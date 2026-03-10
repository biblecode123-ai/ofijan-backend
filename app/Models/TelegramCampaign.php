<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TelegramCampaign extends Model
{
    use HasFactory;

    protected $fillable = [
        'admin_id',
        'category_id',
        'topic_id',
        'number_of_questions',
        'message_text',
    ];

    protected $casts = [
        'number_of_questions' => 'integer',
    ];

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function category()
    {
        return $this->belongsTo(ExamCategory::class, 'category_id');
    }

    public function topic()
    {
        return $this->belongsTo(Topic::class, 'topic_id');
    }
}
