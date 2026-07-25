<?php

namespace App\Models\TutorMarketplace;

use App\Models\User;
use App\Models\TutorProfile;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $tutor_profile_id
 * @property int|null $tutor_application_id
 * @property string $document_type
 * @property string $file_path
 * @property string $original_name
 * @property string|null $mime_type
 * @property int|null $file_size
 * @property string $verification_status
 * @property string|null $admin_notes
 * @property int|null $verified_by
 * @property string|null $verified_at
 * @property-read TutorProfile $tutorProfile
 * @property-read User|null $verifier
 */
class TutorDocument extends Model
{
    protected $table = 'tutor_documents';

    protected $fillable = [
        'tutor_profile_id',
        'tutor_application_id',
        'document_type',
        'file_path',
        'original_name',
        'mime_type',
        'file_size',
        'verification_status',
        'admin_notes',
        'verified_by',
        'verified_at',
    ];

    protected $casts = [
        'file_size' => 'integer',
        'verified_at' => 'datetime',
    ];

    public function tutorProfile(): BelongsTo
    {
        return $this->belongsTo(TutorProfile::class, 'tutor_profile_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /**
     * Get the application this document belongs to.
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(\App\Models\TutorMarketplace\TutorApplication::class, 'tutor_application_id');
    }
}
