<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * App\Models\ScholarshipImage
 *
 * @property int $id
 * @property int $scholarship_id
 * @property string $image_url
 * @property string|null $caption
 * @property int $sort_order
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\Scholarship $scholarship
 * @method static \Illuminate\Database\Eloquent\Builder|ScholarshipImage newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ScholarshipImage newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ScholarshipImage query()
 * @method static \Illuminate\Database\Eloquent\Builder|ScholarshipImage whereCaption($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ScholarshipImage whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ScholarshipImage whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ScholarshipImage whereImageUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ScholarshipImage whereScholarshipId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ScholarshipImage whereSortOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ScholarshipImage whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class ScholarshipImage extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'scholarship_id',
        'image_url',
        'caption',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    public function scholarship()
    {
        return $this->belongsTo(Scholarship::class);
    }
}
