<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlankAnswer extends Model
{
    use HasFactory;

    protected $fillable = [
        'question_id',
        'correct_answer',
    ];

    protected $casts = [
        'correct_answer' => 'string',
    ];

    public function question()
    {
        return $this->belongsTo(Question::class);
    }
}
