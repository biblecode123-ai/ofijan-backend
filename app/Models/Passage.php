<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Passage extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'created_by',
    ];

    /**
     * Get the user who created this passage.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the questions associated with this passage.
     */
    public function questions()
    {
        return $this->hasMany(Question::class, 'passage_id');
    }

    /**
     * Get all of the passage's instructions.
     */
    public function instructions()
    {
        return $this->morphMany(Instruction::class, 'context');
    }
}
