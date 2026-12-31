<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentRecommendation extends Model
{
    protected $fillable = [
        'student_id', 'weekly_report_id', 'recommendation_rule_id', 'area_type',
        'area_id', 'numbers_used', 'status', 'score_before', 'score_after',
        'opened_at', 'completed_at',
    ];

    protected $casts = [
        'numbers_used' => 'array',
        'score_before' => 'float',
        'score_after' => 'float',
        'opened_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function weeklyReport(): BelongsTo
    {
        return $this->belongsTo(StudentWeeklyReport::class, 'weekly_report_id');
    }

    public function rule(): BelongsTo
    {
        return $this->belongsTo(RecommendationRule::class, 'recommendation_rule_id');
    }
}
