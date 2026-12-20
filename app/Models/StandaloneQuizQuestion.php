<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StandaloneQuizQuestion extends Model
{
    protected $table = 'standalone_quiz_questions';
    protected $fillable = ['quiz_id', 'question_text', 'explanation', 'question_type', 'points', 'time_limit_seconds', 'sort_order'];
    protected $casts = ['points' => 'decimal:2'];

    public function quiz() { return $this->belongsTo(StandaloneQuiz::class, 'quiz_id'); }
    public function options() { return $this->hasMany(StandaloneQuizOption::class, 'question_id')->orderBy('sort_order'); }
    public function answers() { return $this->hasMany(StandaloneQuizAnswer::class, 'question_id'); }
}
