<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StandaloneQuizOption extends Model
{
    protected $table = 'standalone_quiz_options';
    protected $fillable = ['question_id', 'option_text', 'match_text', 'option_image', 'is_correct', 'sort_order'];
    protected $casts = ['is_correct' => 'boolean'];
    protected $appends = ['option_image_url'];

    public function getOptionImageUrlAttribute(): ?string
    {
        return \App\Services\StandaloneQuiz\StandaloneQuizContent::imageUrl($this->attributes['option_image'] ?? null);
    }

    public function question() { return $this->belongsTo(StandaloneQuizQuestion::class, 'question_id'); }
}
