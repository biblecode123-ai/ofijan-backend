<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EssayAnswer extends Model
{
    use HasFactory;

    protected $fillable = [
        'question_id',
        'reference_answer',
    ];

    protected $casts = [
        'reference_answer' => 'string',
    ];

    public function question()
    {
        return $this->belongsTo(Question::class);
    }
}
