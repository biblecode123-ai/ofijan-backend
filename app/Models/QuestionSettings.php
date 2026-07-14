<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuestionSettings extends Model
{
    use HasFactory;

    protected $fillable = [
        'easy_threshold_percentage',
        'medium_threshold_percentage',
        'auto_suggest_difficulty',
    ];

    protected $casts = [
        'auto_suggest_difficulty' => 'boolean',
    ];
}
