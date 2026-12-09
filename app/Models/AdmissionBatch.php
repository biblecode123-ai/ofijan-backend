<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AdmissionBatch extends Model
{
    protected $fillable = [
        'name',
        'academic_year',
        'intake_year',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'intake_year' => 'integer',
    ];

    public function enrollments(): HasMany
    {
        return $this->hasMany(StudentEnrollment::class);
    }
}
