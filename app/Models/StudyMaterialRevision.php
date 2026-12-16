<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * One saved version of a short note: what it said, which curriculum places
 * it covered and who made the change. A proposed revision waits for an
 * admin; applied ones are the note's history.
 */
class StudyMaterialRevision extends Model
{
    public const UPDATED_AT = null;

    public const STATUS_APPLIED = 'applied';
    public const STATUS_PROPOSED = 'proposed';
    public const STATUS_REJECTED = 'rejected';
    /** A proposal an admin applied; the note's new state is saved as the next applied revision. */
    public const STATUS_ACCEPTED = 'accepted';

    protected $guarded = ['id'];

    protected $casts = [
        'places' => 'array',
        'decided_at' => 'datetime',
        'created_at' => 'datetime',
    ];

    public function material()
    {
        return $this->belongsTo(StudyMaterial::class, 'study_material_id');
    }
}
