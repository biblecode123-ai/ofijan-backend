<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\DocxImport
 *
 * One uploaded DOCX document for one examination, plus the review state of the
 * questions extracted from it. Import tracking only — the questions themselves
 * live in `questions` once approved and imported.
 *
 * @property int $id
 * @property int $exam_id
 * @property int $user_id
 * @property string $original_filename
 * @property string $stored_path
 * @property string $checksum
 * @property int $size
 * @property string $status
 * @property array|null $settings
 * @property array|null $stats
 * @property array|null $warnings
 * @property string|null $error
 * @property \Illuminate\Support\Carbon|null $imported_at
 * @property-read \App\Models\Exam $exam
 * @property-read \App\Models\User $uploader
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\DocxImportQuestion> $questions
 */
class DocxImport extends Model
{
    use HasFactory;

    public const STATUS_UPLOADED = 'uploaded';
    public const STATUS_EXTRACTED = 'extracted';
    public const STATUS_IMPORTING = 'importing';
    public const STATUS_IMPORTED = 'imported';
    public const STATUS_PARTIAL = 'partial';
    public const STATUS_FAILED = 'failed';

    protected $fillable = [
        'exam_id',
        'user_id',
        'original_filename',
        'stored_path',
        'checksum',
        'size',
        'status',
        'settings',
        'stats',
        'warnings',
        'error',
        'imported_at',
    ];

    protected $casts = [
        'settings' => 'array',
        'stats' => 'array',
        'warnings' => 'array',
        'size' => 'integer',
        'imported_at' => 'datetime',
    ];

    public function exam()
    {
        return $this->belongsTo(Exam::class, 'exam_id');
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function questions()
    {
        return $this->hasMany(DocxImportQuestion::class)->orderBy('position');
    }
}
