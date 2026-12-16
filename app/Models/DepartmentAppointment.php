<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A governance appointment held by an existing user on top of their role.
 *
 * users.role_id is single-valued, so a teacher who chairs a department keeps
 * the teacher role and receives a department_appointments row instead of a new
 * account role. Authorization reads these rows, never role_id alone.
 */
class DepartmentAppointment extends Model
{
    public const POSITION_HEAD = 'department_head';
    public const POSITION_COMMITTEE = 'exam_committee';

    protected $fillable = [
        'user_id',
        'department_id',
        'position',
        'appointed_by',
        'is_active',
        'starts_at',
        'ends_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'starts_at' => 'date',
        'ends_at' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function appointedBy()
    {
        return $this->belongsTo(User::class, 'appointed_by');
    }

    /** An appointment is effective only while active and inside its dates. */
    public function scopeEffective($query)
    {
        return $query->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', now()->toDateString());
            })
            ->where(function ($q) {
                $q->whereNull('ends_at')->orWhere('ends_at', '>=', now()->toDateString());
            });
    }
}
