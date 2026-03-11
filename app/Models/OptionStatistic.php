<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OptionStatistic extends Model
{
    use HasFactory;

    protected $fillable = [
        'question_id',
        'option_id',
        'selected_count',
    ];

    protected $casts = [
        'selected_count' => 'integer',
    ];

    public function question()
    {
        return $this->belongsTo(Question::class, 'question_id');
    }

    public function option()
    {
        return $this->belongsTo(QuestionOption::class, 'option_id');
    }

    /**
     * Increment the selection count for this option.
     *
     * @return void
     */
    public function recordSelection()
    {
        $this->selected_count += 1;
        $this->save();
    }
}
