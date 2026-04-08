<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * App\Models\ShowcasedStudent
 *
 * @property int $id
 * @property int $student_id
 * @property string $profile_type
 * @property int|null $tutor_profile_id
 * @property \Illuminate\Support\Carbon|null $start_date
 * @property \Illuminate\Support\Carbon|null $end_date
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read mixed $profile_type_label
 * @property-read \App\Models\User $student
 * @property-read \App\Models\TutorProfile|null $tutorProfile
 * @method static \Illuminate\Database\Eloquent\Builder|ShowcasedStudent newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ShowcasedStudent newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ShowcasedStudent query()
 * @method static \Illuminate\Database\Eloquent\Builder|ShowcasedStudent whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ShowcasedStudent whereEndDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ShowcasedStudent whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ShowcasedStudent whereProfileType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ShowcasedStudent whereStartDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ShowcasedStudent whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ShowcasedStudent whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ShowcasedStudent whereTutorProfileId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ShowcasedStudent whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class ShowcasedStudent extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'student_id',
        'profile_type',
        'tutor_profile_id',
        'start_date',
        'end_date',
        'status',
    ];

    protected $casts = [
        'profile_type' => 'string',
        'start_date' => 'date',
        'end_date' => 'date',
        'status' => 'string',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function tutorProfile()
    {
        return $this->belongsTo(TutorProfile::class, 'tutor_profile_id');
    }

    /**
     * Check if showcase is currently active.
     */
    public function isActive()
    {
        if ($this->status !== 'active') {
            return false;
        }

        $now = now()->toDateString();

        if ($this->start_date && $now < $this->start_date) {
            return false;
        }

        if ($this->end_date && $now > $this->end_date) {
            return false;
        }

        return true;
    }

    /**
     * Get profile type label.
     */
    public function getProfileTypeLabelAttribute()
    {
        return $this->profile_type === 'competition' ? 'Competition Winner' : 'Top Achiever';
    }
}
