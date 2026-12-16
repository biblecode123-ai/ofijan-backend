<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentImportRow extends Model
{
    protected $fillable = [
        'student_import_batch_id',
        'row_number',
        'student_id',
        'first_name',
        'middle_name',
        'last_name',
        'gender',
        'email',
        'phone_number',
        'status',
        'errors',
        'user_id',
        'payload',
    ];

    protected $casts = [
        'errors' => 'array',
        'payload' => 'array',
        'row_number' => 'integer',
    ];

    public function batch(): BelongsTo
    {
        return $this->belongsTo(StudentImportBatch::class, 'student_import_batch_id');
    }
}
