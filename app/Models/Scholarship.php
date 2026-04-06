<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\ScholarshipType;
use App\Models\User;
use App\Models\TelegramScholarshipNotification;
use App\Models\ScholarshipImage;

/**
 * App\Models\Scholarship
 *
 * @property int $id
 * @property string $title
 * @property string $description
 * @property string|null $study_field
 * @property int|null $scholarship_type_id
 * @property string $country
 * @property string|null $target_countries
 * @property \Illuminate\Support\Carbon $deadline
 * @property string $application_link
 * @property bool $is_active
 * @property int $created_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $requirements
 * @property string|null $benefits
 * @property string|null $amount
 * @property string|null $currency
 * @property string|null $status
 * @property \Illuminate\Support\Carbon|null $telegram_sent_at
 * @property string|null $contact_email
 * @property string|null $contact_phone
 * @property string|null $education_level
 * @property bool|null $is_fully_funded
 * @property string|null $image
 * @property-read User $createdBy
 * @property-read \Illuminate\Database\Eloquent\Collection<int, ScholarshipImage> $images
 * @property-read int|null $images_count
 * @property-read ScholarshipType|null $scholarshipType
 * @property-read \Illuminate\Database\Eloquent\Collection<int, TelegramScholarshipNotification> $telegramScholarshipNotifications
 * @property-read int|null $telegram_scholarship_notifications_count
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship query()
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship whereAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship whereApplicationLink($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship whereBenefits($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship whereContactEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship whereContactPhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship whereCountry($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship whereCurrency($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship whereDeadline($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship whereEducationLevel($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship whereImage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship whereIsFullyFunded($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship whereRequirements($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship whereScholarshipTypeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship whereStudyField($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship whereTargetCountries($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship whereTelegramSentAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Scholarship whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Scholarship extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'study_field',
        'country',
        'target_countries',
        'deadline',
        'application_link',
        'scholarship_type_id',
        'created_by',
        'is_active',
        'requirements',
        'benefits',
        'amount',
        'currency',
        'status',
        'contact_email',
        'contact_phone',
        'education_level',
        'is_fully_funded',
        'image',
        'telegram_sent_at',
    ];

    protected $casts = [
        'deadline' => 'date',
        'is_active' => 'boolean',
        'amount' => 'decimal:2',
        'is_fully_funded' => 'boolean',
        'telegram_sent_at' => 'datetime',
    ];

    public function scholarshipType(): BelongsTo
    {
        return $this->belongsTo(ScholarshipType::class, 'scholarship_type_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function telegramScholarshipNotifications(): HasMany
    {
        return $this->hasMany(TelegramScholarshipNotification::class, 'scholarship_id');
    }

    /**
     * Get the images for this scholarship.
     */
    public function images(): HasMany
    {
        return $this->hasMany(ScholarshipImage::class, 'scholarship_id')->orderBy('sort_order');
    }
}
