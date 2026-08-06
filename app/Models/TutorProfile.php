<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * App\Models\TutorProfile
 *
 * @property int $id
 * @property int $student_id
 * @property string|null $bio
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TutorGrade> $grades
 * @property-read int|null $grades_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TutorMessage> $receivedMessages
 * @property-read int|null $received_messages_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TutorMessage> $sentMessages
 * @property-read int|null $sent_messages_count
 * @property-read \App\Models\ShowcasedStudent|null $showcasedStudent
 * @property-read \App\Models\User $student
 * @method static \Illuminate\Database\Eloquent\Builder|TutorProfile newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TutorProfile newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TutorProfile query()
 * @method static \Illuminate\Database\Eloquent\Builder|TutorProfile whereBio($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TutorProfile whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TutorProfile whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TutorProfile whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TutorProfile whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TutorProfile whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class TutorProfile extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'student_id',
        'bio',
        'status',
    ];

    protected $casts = [
        'status' => 'string',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    /**
     * Alias of `user` — the marketplace controllers eager-load `student`
     * (e.g. `with(['student:id,name', 'grades'])`), so this relation must
     * exist or Laravel throws a RelationNotFoundException and the whole
     * `/tutors/marketplace` endpoint 500s.
     */
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function grades()
    {
        return $this->hasMany(TutorGrade::class, 'tutor_profile_id');
    }

    public function showcasedStudent()
    {
        return $this->hasOne(ShowcasedStudent::class, 'tutor_profile_id');
    }

    public function sentMessages()
    {
        return $this->hasMany(TutorMessage::class, 'sender_id');
    }

    public function receivedMessages()
    {
        return $this->hasMany(TutorMessage::class, 'receiver_id');
    }

    public function subjects()
    {
        return $this->hasMany(\App\Models\TutorMarketplace\TutorSubject::class, 'tutor_profile_id');
    }

    public function availability()
    {
        return $this->hasMany(\App\Models\TutorMarketplace\TutorAvailability::class, 'tutor_profile_id');
    }

    public function documents()
    {
        return $this->hasMany(\App\Models\TutorMarketplace\TutorDocument::class, 'tutor_profile_id');
    }

    public function reviews()
    {
        return $this->hasMany(\App\Models\TutorMarketplace\TutorReview::class, 'tutor_profile_id');
    }

    /**
     * Check if tutor is active.
     */
    public function isActive()
    {
        return $this->status === 'active';
    }

    /**
     * Activate the tutor profile.
     */
    public function activate()
    {
        $this->status = 'active';
        $this->save();
    }

    /**
     * Deactivate the tutor profile.
     */
    public function deactivate()
    {
        $this->status = 'inactive';
        $this->save();
    }
}
