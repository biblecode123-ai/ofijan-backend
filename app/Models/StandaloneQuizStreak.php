<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StandaloneQuizStreak extends Model
{
    protected $table = 'standalone_quiz_streaks';
    protected $fillable = [
        'user_id', 'daily_participation_current', 'daily_participation_best',
        'last_participation_date', 'consecutive_correct_current', 'consecutive_correct_best',
    ];
    protected $casts = ['last_participation_date' => 'date'];

    public function user() { return $this->belongsTo(User::class); }
}
