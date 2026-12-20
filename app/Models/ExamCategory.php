<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

/**
 * App\Models\ExamCategory
 *
 * @property int $id
 * @property string $name
 * @property string|null $slug
 * @property string|null $description
 * @property bool $is_real_exam
 * @property string|null $encrypted_name
 * @property string|null $encrypted_description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Exam> $exams
 * @property-read int|null $exams_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Topic> $topics
 * @property-read int|null $topics_count
 *
 * @method static \Database\Factories\ExamCategoryFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|ExamCategory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ExamCategory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ExamCategory query()
 * @method static \Illuminate\Database\Eloquent\Builder|ExamCategory whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamCategory whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamCategory whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamCategory whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamCategory whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamCategory whereUpdatedAt($value)
 *
 * @mixin \Eloquent
 */
class ExamCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'is_real_exam',
        'encrypted_name',
        'encrypted_description',
        'time_limit_unit_seconds',
        'time_limit_minutes',
    ];

    protected $casts = [
        'is_real_exam' => 'boolean',
        'encrypted_name' => 'encrypted',
        'encrypted_description' => 'encrypted',
        'time_limit_unit_seconds' => 'boolean',
        'time_limit_minutes' => 'integer',
    ];

    /**
     * Get departments for this category.
     */
    public function departments()
    {
        return $this->hasMany(Department::class);
    }

    /**
     * Get exams for this category.
     */
    public function exams()
    {
        return $this->hasMany(Exam::class, 'category_id');
    }

    /**
     * Get topics for this category.
     */
    public function topics()
    {
        return $this->hasMany(Topic::class, 'category_id');
    }

    /**
     * Get questions for this category through its exams.
     */
    public function questions()
    {
        return $this->hasManyThrough(Question::class, Exam::class, 'category_id', 'exam_id');
    }

    /**
     * Get the display name (encrypted or original)
     */
    public function getDisplayNameAttribute()
    {
        return $this->is_real_exam
            ? ($this->encrypted_name ?? $this->name)
            : $this->name;
    }

    /**
     * Get the display description (encrypted or original)
     */
    public function getDisplayDescriptionAttribute()
    {
        return $this->is_real_exam
            ? ($this->encrypted_description ?? $this->description)
            : $this->description;
    }

    /**
     * Set the encrypted name when this is a real exam
     */
    public function setEncryptedNameAttribute($value)
    {
        if ($this->is_real_exam) {
            $this->attributes['encrypted_name'] = Crypt::encryptString($value);
        }
    }

    /**
     * Set the encrypted description when this is a real exam
     */
    public function setEncryptedDescriptionAttribute($value)
    {
        if ($this->is_real_exam) {
            $this->attributes['encrypted_description'] = Crypt::encryptString($value);
        }
    }

    /**
     * Get allowed exam modes for this category.
     */
    public function getAllowedModes(): array
    {
        $slug = strtolower($this->slug);
        
        if ($slug === 'realexam' || $slug === 'real-exam' || $this->is_real_exam) {
            // Catalog name is 'real_state' (exam_modes). 'real_exam' never
            // matches what clients send or what ExamCategoryRules returns,
            // so a real-exam category could never start an attempt.
            return ['real_state'];
        }
        
        // Public academic categories
        return ['test', 'study'];
    }
}
