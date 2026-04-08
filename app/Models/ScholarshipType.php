<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * App\Models\ScholarshipType
 *
 * @property int $id
 * @property string $name
 * @property string|null $type_name
 * @property string|null $description
 * @property string|null $telegram_channel_id
 * @property string|null $telegram_channel_username
 * @property string|null $icon
 * @property string|null $color
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Scholarship> $scholarships
 * @property-read int|null $scholarships_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\StudentScholarshipPreference> $studentScholarshipPreferences
 * @property-read int|null $student_scholarship_preferences_count
 * @method static \Illuminate\Database\Eloquent\Builder|ScholarshipType newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ScholarshipType newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ScholarshipType query()
 * @method static \Illuminate\Database\Eloquent\Builder|ScholarshipType whereColor($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ScholarshipType whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ScholarshipType whereIcon($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ScholarshipType whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ScholarshipType whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ScholarshipType whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ScholarshipType whereTelegramChannelId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ScholarshipType whereTelegramChannelUsername($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ScholarshipType whereTypeName($value)
 * @mixin \Eloquent
 */
class ScholarshipType extends Model
{
    use HasFactory, SoftDeletes;

    public $timestamps = false;

    protected $fillable = [
        'name',
        'type_name',
        'description',
        'icon',
        'color',
        'is_active',
        'telegram_channel_id',
        'telegram_channel_username',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function scholarships()
    {
        return $this->hasMany(Scholarship::class);
    }

    public function studentScholarshipPreferences()
    {
        return $this->hasMany(StudentScholarshipPreference::class, 'scholarship_type_id');
    }
}
