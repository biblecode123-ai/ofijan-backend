<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StandaloneQuizQuestion extends Model
{
    protected $table = 'standalone_quiz_questions';
    protected $fillable = [
        'quiz_id', 'question_text', 'question_image', 'passage_title', 'passage', 'media', 'accepted_answers',
        'explanation', 'question_type', 'points', 'time_limit_seconds', 'sort_order',
        'difficulty', 'tags', 'hint',
    ];
    protected $casts = ['points' => 'decimal:2', 'media' => 'array', 'accepted_answers' => 'array', 'tags' => 'array'];
    protected $appends = ['question_image_url', 'audio_url'];

    /** Public URL of the question's audio clip, for the editor to play back. */
    public function getAudioUrlAttribute(): ?string
    {
        $media = $this->media;
        $path = is_array($media) ? ($media['audio'] ?? null) : null;

        return is_string($path) ? \App\Services\StandaloneQuiz\StandaloneQuizContent::imageUrl($path) : null;
    }

    public function getQuestionImageUrlAttribute(): ?string
    {
        return \App\Services\StandaloneQuiz\StandaloneQuizContent::imageUrl($this->attributes['question_image'] ?? null);
    }

    public function quiz() { return $this->belongsTo(StandaloneQuiz::class, 'quiz_id'); }
    public function options() { return $this->hasMany(StandaloneQuizOption::class, 'question_id')->orderBy('sort_order'); }
    public function answers() { return $this->hasMany(StandaloneQuizAnswer::class, 'question_id'); }
}
