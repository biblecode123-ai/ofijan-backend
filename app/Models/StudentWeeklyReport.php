<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentWeeklyReport extends Model
{
    protected $fillable = ['student_id', 'period_start', 'period_end', 'payload', 'generated_at', 'telegram_delivered_at', 'delivery_channel', 'delivery_status', 'delivery_error'];

    protected $casts = [
        'period_start' => 'date',
        'period_end' => 'date',
        'payload' => 'array',
        'generated_at' => 'datetime',
        'telegram_delivered_at' => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}
