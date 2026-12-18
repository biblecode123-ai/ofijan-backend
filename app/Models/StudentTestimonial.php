<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * App\Models\StudentTestimonial
 *
 * @property int $id
 * @property int $student_id
 * @property string $testimonial
 * @property int $rating
 * @property bool $is_approved
 * @property bool $is_featured
 * @property string|null $student_name
 * @property string|null $student_avatar
 * @property string|null $course_or_exam
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\User $student
 * @method static \Illuminate\Database\Eloquent\Builder|StudentTestimonial approved()
 * @method static \Illuminate\Database\Eloquent\Builder|StudentTestimonial featured()
 * @method static \Database\Factories\StudentTestimonialFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|StudentTestimonial newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|StudentTestimonial newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|StudentTestimonial pending()
 * @method static \Illuminate\Database\Eloquent\Builder|StudentTestimonial query()
 * @method static \Illuminate\Database\Eloquent\Builder|StudentTestimonial whereCourseOrExam($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentTestimonial whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentTestimonial whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentTestimonial whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentTestimonial whereIsApproved($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentTestimonial whereIsFeatured($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentTestimonial whereRating($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentTestimonial whereStudentAvatar($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentTestimonial whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentTestimonial whereStudentName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentTestimonial whereTestimonial($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentTestimonial whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class StudentTestimonial extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'student_id',
        'testimonial',
        'rating',
        'is_approved',
        'is_featured',
        'student_name',
        'student_avatar',
        'course_or_exam',
    ];

    protected $casts = [
        'student_id' => 'integer',
        'rating' => 'integer',
        'is_approved' => 'boolean',
        'is_featured' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
        'rejected_at' => 'datetime',
        'reviewed_at' => 'datetime',
        'edited_at' => 'datetime',
    ];

    /** Name shown on a review the student asked to post anonymously. */
    public const ANONYMOUS_NAME = 'Anonymous student';

    /** Largest page size the public and admin lists will return. */
    public const MAX_PER_PAGE = 50;

    /** Most reviews the homepage shows, and so the most that can be featured. */
    public const HOMEPAGE_LIMIT = 3;

    /** Cache key of the homepage bundle that embeds the published reviews. */
    public const HOMEPAGE_CACHE_KEY = 'api_homepage_bundle';

    /**
     * Drop the cached homepage bundle whenever a review changes, so an
     * approved, edited or removed review is reflected on the next request
     * instead of waiting for the 60 second cache to expire.
     */
    protected static function booted(): void
    {
        $forget = static function (): void {
            \Illuminate\Support\Facades\Cache::forget(self::HOMEPAGE_CACHE_KEY);
        };

        static::saved($forget);
        static::deleted($forget);
        static::restored($forget);
    }

    /** @var bool|null cached check for the moderation columns */
    private static ?bool $hasModerationColumns = null;

    /**
     * True once the moderation migration has run. Lets this code run against a
     * database that hasn't been migrated yet: "rejected" then simply means
     * nothing and every unapproved review counts as pending.
     */
    public static function hasModerationColumns(): bool
    {
        if (static::$hasModerationColumns === null) {
            try {
                static::$hasModerationColumns = \Illuminate\Support\Facades\Schema::hasColumn('student_testimonials', 'rejected_at');
            } catch (\Throwable $e) {
                static::$hasModerationColumns = false;
            }
        }

        return static::$hasModerationColumns;
    }

    /** For tests that change the schema. */
    public static function forgetSchemaCache(): void
    {
        static::$hasModerationColumns = null;
    }

    /** pending, approved or rejected */
    public function getModerationStatusAttribute(): string
    {
        if ($this->is_approved) {
            return 'approved';
        }

        return static::hasModerationColumns() && $this->rejected_at ? 'rejected' : 'pending';
    }

    /** Whether the review is about the Exit Exam or the GAT (homepage rule). */
    public function isAboutExitExamOrGat(): bool
    {
        $value = strtolower((string) $this->course_or_exam);

        return str_contains($value, 'exit')
            || str_contains($value, 'graduate admission')
            || (bool) preg_match('/(^|[^a-z])n?gat([^a-z]|$)/', $value);
    }

    /**
     * The reviews the homepage shows, in order: approved featured reviews
     * first, then other approved Exit Exam or GAT reviews, newest first, at
     * most HOMEPAGE_LIMIT and never the same review twice.
     */
    public static function homepageSelection(int $limit = self::HOMEPAGE_LIMIT)
    {
        return static::query()
            ->with(['student:id,name,avatar'])
            ->approved()
            ->aboutExitExamOrGat()
            ->orderByDesc('is_featured')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit($limit * 4)
            ->get()
            ->unique(fn ($testimonial) => mb_strtolower(trim((string) $testimonial->testimonial)))
            ->take($limit)
            ->values();
    }

    /**
     * Create a review from a student's own submission.
     *
     * Only the fields a student may set are copied: a submission can never
     * approve or feature itself, and the avatar always comes from the
     * student's account rather than from the request. Every new review
     * waits for an admin to approve it.
     *
     * @param  \App\Models\User  $user
     * @param  array<string, mixed>  $input  validated request data
     */
    public static function createFromSubmission($user, array $input): self
    {
        $anonymous = filter_var($input['is_anonymous'] ?? false, FILTER_VALIDATE_BOOLEAN);
        $chosenName = trim((string) ($input['student_name'] ?? ''));

        $testimonial = new static();
        $testimonial->forceFill([
            'student_id' => $user->id,
            'testimonial' => trim((string) $input['testimonial']),
            'rating' => (int) $input['rating'],
            'course_or_exam' => isset($input['course_or_exam']) ? trim((string) $input['course_or_exam']) : null,
            'student_name' => $anonymous ? self::ANONYMOUS_NAME : ($chosenName !== '' ? $chosenName : $user->name),
            'student_avatar' => $anonymous ? null : $user->avatar,
            'is_approved' => false,
            'is_featured' => false,
        ])->save();

        return $testimonial;
    }

    /** Clamp a requested page size to 1..MAX_PER_PAGE. */
    public static function perPage($value, int $default = 10): int
    {
        $n = (int) ($value ?? $default);

        return max(1, min($n > 0 ? $n : $default, self::MAX_PER_PAGE));
    }

    /**
     * Reviews about the two exams Ofijan serves: the University Exit Exam
     * and the GAT (also written NGAT or "Graduate Admission Test").
     */
    public function scopeAboutExitExamOrGat($query)
    {
        return $query->where(function ($q) {
            $q->whereRaw('LOWER(course_or_exam) LIKE ?', ['%exit%'])
                ->orWhereRaw('LOWER(course_or_exam) LIKE ?', ['%graduate admission%'])
                ->orWhereRaw('LOWER(course_or_exam) LIKE ?', ['%gat%']);
        });
    }

    /**
     * Get the student that owns the testimonial.
     */
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    /**
     * Get the display name for the student.
     */
    public function getDisplayNameAttribute(): string
    {
        return $this->student_name ?: ($this->student ? $this->student->name : 'Anonymous');
    }

    /**
     * Get the display avatar for the student.
     */
    public function getDisplayAvatarAttribute(): ?string
    {
        return $this->student_avatar ?: ($this->student ? $this->student->avatar : null);
    }

    /**
     * Get formatted rating with stars.
     */
    public function getFormattedRatingAttribute(): string
    {
        return str_repeat('&#9733;', $this->rating) . str_repeat('&#9734;', 5 - $this->rating);
    }

    /**
     * Scope to get only approved testimonials.
     */
    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }

    /**
     * Scope to get only featured testimonials.
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope to get only pending testimonials.
     */
    public function scopePending($query)
    {
        $query->where('is_approved', false);
        if (static::hasModerationColumns()) {
            $query->whereNull('rejected_at');
        }

        return $query;
    }

    /**
     * Scope to get rejected testimonials.
     */
    public function scopeRejected($query)
    {
        if (! static::hasModerationColumns()) {
            return $query->whereRaw('1 = 0');
        }

        return $query->where('is_approved', false)->whereNotNull('rejected_at');
    }

    /**
     * Scope to get testimonials by rating.
     */
    public function scopeByRating($query, $rating)
    {
        return $query->where('rating', $rating);
    }

    /**
     * Scope to get testimonials by course/exam.
     */
    public function scopeByCourse($query, $course)
    {
        return $query->where('course_or_exam', $course);
    }

    /**
     * Approve the testimonial.
     */
    public function approve(): bool
    {
        return $this->update(['is_approved' => true]);
    }

    /**
     * Feature the testimonial.
     */
    public function feature(): bool
    {
        return $this->update(['is_featured' => true]);
    }

    /**
     * Unfeature the testimonial.
     */
    public function unfeature(): bool
    {
        return $this->update(['is_featured' => false]);
    }

    /**
     * Check if testimonial is approved.
     */
    public function isApproved(): bool
    {
        return $this->is_approved;
    }

    /**
     * Check if testimonial is featured.
     */
    public function isFeatured(): bool
    {
        return $this->is_featured;
    }
}
