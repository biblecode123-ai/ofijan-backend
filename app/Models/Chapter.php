<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Chapter extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'course_id',
        'name',
        'order_index',
        'description',
        'learning_objectives',
        'source_number',
        'source_label',
        'is_active',
    ];

    // Laravel 9 reads casts only from this property. A casts() method (the
    // Laravel 11 style) is ignored here, which left learning_objectives
    // unencoded and made every curriculum import with objectives fail with
    // "Array to string conversion".
    protected $casts = [
        'order_index' => 'integer',
        'learning_objectives' => 'array',
        'is_active' => 'boolean',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function topics(): HasMany
    {
        return $this->hasMany(Topic::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }

    public function studyMaterials(): HasMany
    {
        return $this->hasMany(StudyMaterial::class);
    }
}
