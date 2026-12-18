<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StandaloneQuizOption extends Model
{
    protected $table = 'standalone_quiz_options';
    protected $fillable = ['question_id', 'option_text', 'is_correct', 'sort_order'];
    protected $casts = ['is_correct' => 'boolean'];

    public function question() { return $this->belongsTo(StandaloneQuizQuestion::class, 'question_id'); }
}
