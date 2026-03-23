<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TelegramCampaign extends Model
{
    use HasFactory;

    protected $fillable = [
        'campaign_name',
        'campaign_type',
        'target_audience',
        'message_content',
        'media_url',
        'button_text',
        'button_url',
        'scheduled_at',
        'sent_at',
        'is_active',
        'send_immediately',
        'target_roles',
        'target_specific_users',
        'metadata',
        'created_by',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'sent_at' => 'datetime',
        'is_active' => 'boolean',
        'send_immediately' => 'boolean',
        'target_roles' => 'array',
        'target_specific_users' => 'array',
        'metadata' => 'array',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
