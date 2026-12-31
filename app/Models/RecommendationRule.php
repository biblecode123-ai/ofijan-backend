<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RecommendationRule extends Model
{
    protected $fillable = [
        'name', 'metric', 'operator', 'threshold', 'minimum_questions',
        'message_templates', 'action_type', 'priority', 'active',
    ];

    protected $casts = [
        'threshold' => 'float',
        'minimum_questions' => 'integer',
        'message_templates' => 'array',
        'priority' => 'integer',
        'active' => 'boolean',
    ];

    public function studentRecommendations(): HasMany
    {
        return $this->hasMany(StudentRecommendation::class, 'recommendation_rule_id');
    }
}
