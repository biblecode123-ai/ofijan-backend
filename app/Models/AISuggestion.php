<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AISuggestion extends Model
{
    use HasFactory;

    protected $table = 'ai_content_suggestions';

    protected $fillable = [
        'question_id',
        'type',
        'old_value',
        'suggested_value',
        'confidence_score',
        'status',
        'generated_by',
        'rejection_reason',
    ];

    protected $casts = [
        'suggested_value' => 'array',
        'confidence_score' => 'float',
    ];

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }

    public function approve(): void
    {
        $this->update(['status' => 'approved']);
    }

    public function reject(?string $reason = null): void
    {
        $this->update([
            'status' => 'rejected',
            'rejection_reason' => $reason,
        ]);
    }
}
