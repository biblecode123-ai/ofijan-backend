<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * App\Models\TutorGrade
 *
 * @property int $id
 * @property int $tutor_profile_id
 * @property int $grade_level
 * @property string|null $hourly_rate
 * @property bool $is_negotiable
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read mixed $formatted_rate
 * @property-read \App\Models\TutorProfile $tutorProfile
 * @method static \Illuminate\Database\Eloquent\Builder|TutorGrade newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TutorGrade newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TutorGrade query()
 * @method static \Illuminate\Database\Eloquent\Builder|TutorGrade whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TutorGrade whereGradeLevel($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TutorGrade whereHourlyRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TutorGrade whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TutorGrade whereIsNegotiable($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TutorGrade whereTutorProfileId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TutorGrade whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class TutorGrade extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'tutor_profile_id',
        'grade_level',
        'hourly_rate',
        'is_negotiable',
    ];

    protected $casts = [
        'grade_level' => 'integer',
        'hourly_rate' => 'decimal:2',
        'is_negotiable' => 'boolean',
    ];

    public function tutorProfile()
    {
        return $this->belongsTo(TutorProfile::class, 'tutor_profile_id');
    }

    /**
     * Get the formatted hourly rate.
     */
    public function getFormattedRateAttribute()
    {
        if ($this->is_negotiable) {
            return 'Negotiable';
        }

        return $this->hourly_rate ? '$'.number_format($this->hourly_rate, 2).'/hr' : 'Not set';
    }
}
