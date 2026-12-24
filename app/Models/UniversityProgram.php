<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UniversityProgram extends Model
{
    public const DEGREE_LEVELS = ['Certificate', 'Diploma', 'Bachelor', 'Master', 'PhD', 'Doctoral Professional', 'Specialty', 'Subspecialty'];

    public const STUDY_MODES = ['Regular', 'Extension', 'Weekend', 'Summer', 'Distance', 'Online'];

    protected $fillable = [
        'university_id',
        'campus_id',
        'name',
        'college',
        'degree_level',
        'study_modes',
        'duration_years',
        'description',
        'admission_requirements',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'study_modes' => 'array',
        'duration_years' => 'float',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function university(): BelongsTo
    {
        return $this->belongsTo(University::class);
    }

    public function campus(): BelongsTo
    {
        return $this->belongsTo(Campus::class);
    }
}
