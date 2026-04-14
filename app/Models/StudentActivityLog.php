<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\StudentActivityLog
 *
 * @property int $id
 * @property int $user_id
 * @property string $activity_type
 * @property int|null $reference_id
 * @property string|null $description
 * @property string|null $user_agent
 * @property string|null $ip_address
 * @property string|null $session_id
 * @property int|null $duration_seconds
 * @property array|null $metadata
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\User $student
 * @method static \Illuminate\Database\Eloquent\Builder|StudentActivityLog newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|StudentActivityLog newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|StudentActivityLog query()
 * @method static \Illuminate\Database\Eloquent\Builder|StudentActivityLog whereActivityType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentActivityLog whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentActivityLog whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentActivityLog whereDurationSeconds($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentActivityLog whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentActivityLog whereIpAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentActivityLog whereMetadata($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentActivityLog whereReferenceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentActivityLog whereSessionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentActivityLog whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentActivityLog whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentActivityLog whereUserAgent($value)
 * @mixin \Eloquent
 */
class StudentActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'activity_type',
        'reference_id',
        'description',
        'activity_description',
        'ip_address',
        'user_agent',
        'session_id',
        'duration_seconds',
        'metadata',
    ];

    protected $casts = [
        'reference_id' => 'integer',
        'duration_seconds' => 'integer',
        'metadata' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the student (user) associated with this activity log.
     * Alias for user() relationship - used by controllers.
     */
    public function student()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
