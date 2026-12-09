<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Append-only history of approval submissions and committee decisions. */
class ExamApprovalEvent extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'exam_id',
        'actor_id',
        'action',
        'from_status',
        'to_status',
        'remarks',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

    public function actor()
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
