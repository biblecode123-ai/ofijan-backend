<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PastPaperImage extends Model
{
    protected $fillable = ['past_paper_question_id', 'position', 'path', 'mime', 'width', 'height', 'bytes'];

    public function question(): BelongsTo
    {
        return $this->belongsTo(PastPaperQuestion::class, 'past_paper_question_id');
    }
}
