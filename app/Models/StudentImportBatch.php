<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudentImportBatch extends Model
{
    protected $fillable = [
        'admin_id',
        'source',
        'original_filename',
        'status',
        'total_rows',
        'valid_rows',
        'invalid_rows',
        'structure',
        'committed_at',
    ];

    protected $casts = [
        'structure' => 'array',
        'committed_at' => 'datetime',
        'total_rows' => 'integer',
        'valid_rows' => 'integer',
        'invalid_rows' => 'integer',
    ];

    public function rows(): HasMany
    {
        return $this->hasMany(StudentImportRow::class, 'student_import_batch_id');
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
