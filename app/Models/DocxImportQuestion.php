<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\DocxImportQuestion
 *
 * One reviewed question draft produced by the DOCX extraction engine.
 * `payload` is the editable draft; `question_id` is filled in only after the
 * row is imported into the examination.
 *
 * @property int $id
 * @property int $docx_import_id
 * @property int $position
 * @property string $status
 * @property array $payload
 * @property array|null $problems
 * @property int|null $question_id
 * @property string|null $error
 * @property \Illuminate\Support\Carbon|null $imported_at
 * @property-read \App\Models\DocxImport $import
 * @property-read \App\Models\Question|null $question
 */
class DocxImportQuestion extends Model
{
    use HasFactory;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_SKIPPED = 'skipped';
    public const STATUS_IMPORTED = 'imported';
    public const STATUS_FAILED = 'failed';

    protected $fillable = [
        'docx_import_id',
        'position',
        'status',
        'payload',
        'problems',
        'question_id',
        'error',
        'imported_at',
    ];

    protected $casts = [
        'payload' => 'array',
        'problems' => 'array',
        'position' => 'integer',
        'imported_at' => 'datetime',
    ];

    public function import()
    {
        return $this->belongsTo(DocxImport::class, 'docx_import_id');
    }

    public function question()
    {
        return $this->belongsTo(Question::class, 'question_id');
    }

    /** Whether this draft may be written into the examination as it stands. */
    public function isImportable(): bool
    {
        return $this->status === self::STATUS_DRAFT
            && ! in_array('invalid_structure', array_column($this->problems ?? [], 'code'), true);
    }
}
