<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StandaloneQuizXpLedger extends Model
{
    protected $table = 'standalone_quiz_xp_ledger';
    protected $fillable = ['user_id', 'quiz_id', 'attempt_id', 'event_type', 'points', 'idempotency_key', 'metadata'];
    protected $casts = ['metadata' => 'array'];

    public function user() { return $this->belongsTo(User::class); }
    public function quiz() { return $this->belongsTo(StandaloneQuiz::class, 'quiz_id')->withTrashed(); }
    public function attempt() { return $this->belongsTo(StandaloneQuizAttempt::class, 'attempt_id'); }
}
