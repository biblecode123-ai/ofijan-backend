<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Milestone extends Model
{
    use HasFactory;

    protected $fillable = [
        'encoder_id',
        'title',
        'description',
        'target_type',
        'target_count',
        'current_count',
        'period_start',
        'period_end',
        'status',
    ];

    protected $casts = [
        'period_start' => 'date',
        'period_end' => 'date',
    ];

    public function encoder()
    {
        return $this->belongsTo(User::class, 'encoder_id');
    }

    /**
     * Check if the milestone is active based on current date.
     */
    public function isActive(): bool
    {
        $now = now();
        return $this->status === 'active' &&
               $now->between($this->period_start, $this->period_end);
    }
}
