<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A saved copy of one department's curriculum. See CurriculumVersionService.
 */
class CurriculumVersion extends Model
{
    protected $table = 'curriculum_versions';

    protected $fillable = [
        'department_id',
        'version_number',
        'label',
        'source',
        'schema_version',
        'checksum',
        'counts',
        'snapshot',
        'note',
        'created_by',
    ];

    protected $casts = [
        'department_id' => 'integer',
        'version_number' => 'integer',
        'counts' => 'array',
        'snapshot' => 'array',
        'created_by' => 'integer',
    ];

    /** The snapshot is large; list views leave it out. */
    protected $hidden = ['snapshot'];

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
