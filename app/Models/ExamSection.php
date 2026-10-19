<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * App\Models\ExamSection
 *
 * @property int $id
 * @property int $exam_id
 * @property string $heading_style
 * @property string $numbering_style
 * @property string $title
 * @property string|null $instructions
 * @property string $shared_material_type
 * @property string|null $shared_material_content
 * @property array|null $media_references
 * @property int $order
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\Exam $exam
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Question> $questions
 * @property-read int|null $questions_count
 *
 * @method static \Illuminate\Database\Eloquent\Builder|ExamSection newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ExamSection newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ExamSection onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|ExamSection query()
 * @method static \Illuminate\Database\Eloquent\Builder|ExamSection whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamSection whereExamId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamSection whereHeadingStyle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamSection whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamSection whereInstructions($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamSection whereMediaReferences($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamSection whereNumberingStyle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamSection whereOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamSection whereSharedMaterialContent($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamSection whereSharedMaterialType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamSection whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ExamSection withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|ExamSection withoutTrashed()
 *
 * @mixin \Eloquent
 */
class ExamSection extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'exam_id',
        'heading_style',
        'numbering_style',
        'title',
        'instructions',
        'shared_material_type',
        'shared_material_content',
        'media_references',
        'order',
    ];

    protected $casts = [
        'media_references' => 'array',
        'order' => 'integer',
    ];

    /**
     * Get the exam that owns the section.
     */
    public function exam()
    {
        return $this->belongsTo(Exam::class, 'exam_id');
    }

    /**
     * Get the questions associated with this section.
     */
    public function questions()
    {
        return $this->belongsToMany(Question::class, 'section_questions', 'section_id', 'question_id')
            ->withPivot('order')
            ->orderBy('section_questions.order');
    }

    /**
     * Get the formatted heading with numbering.
     */
    public function getFormattedHeadingAttribute(): string
    {
        $prefix = '';

        if ($this->heading_style === 'part') {
            $prefix = 'Part ';
        } elseif ($this->heading_style === 'section') {
            $prefix = 'Section ';
        }

        if ($this->numbering_style === 'roman') {
            // Convert order to Roman numeral (1-based)
            $numerals = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X'];
            $index = min($this->order, 10) - 1;
            $prefix .= $numerals[$index] ?? 'I';
        } elseif ($this->numbering_style === 'arabic') {
            $prefix .= ($this->order + 1);
        }

        // For custom heading with no numbering, just return the title
        if ($this->heading_style === 'custom' && $this->numbering_style === 'none') {
            return $this->title;
        }

        return trim($prefix . ': ' . $this->title);
    }

    /**
     * Scope to order sections by their order field.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }
}
