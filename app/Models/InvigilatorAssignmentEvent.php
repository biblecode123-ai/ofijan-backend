<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** History of invigilator assignment changes (assigned / reassigned / removed). */
class InvigilatorAssignmentEvent extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'assignment_id',
        'exam_id',
        'exam_section_id',
        'invigilator_id',
        'actor_id',
        'action',
        'reason',
        'meta',
        'created_at',
    ];

    protected $casts = [
        'meta' => 'array',
        'created_at' => 'datetime',
    ];

    public function assignment()
    {
        return $this->belongsTo(InvigilatorAssignment::class, 'assignment_id');
    }

    public function invigilator()
    {
        return $this->belongsTo(User::class, 'invigilator_id');
    }

    public function actor()
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
