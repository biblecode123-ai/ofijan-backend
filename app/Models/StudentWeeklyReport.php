<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentWeeklyReport extends Model
{
    protected $fillable = ['student_id', 'period_start', 'period_end', 'payload', 'generated_at', 'telegram_delivered_at', 'delivery_channel', 'delivery_status', 'delivery_error', 'generation_status', 'generation_error', 'pdf_path', 'pdf_status', 'pdf_generated_at', 'calculation_version'];

    protected $casts = [
        'period_start' => 'date',
        'period_end' => 'date',
        'payload' => 'array',
        'generated_at' => 'datetime',
        'telegram_delivered_at' => 'datetime',
        'pdf_generated_at' => 'datetime',
    ];

    public function questions()
    {
        return $this->hasMany(StudentWeeklyReportQuestion::class, 'weekly_report_id');
    }

    public function recommendations()
    {
        return $this->hasMany(StudentRecommendation::class, 'weekly_report_id');
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}
