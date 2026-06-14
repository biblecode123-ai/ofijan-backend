<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\Question
 *
 * @property int $id
 * @property mixed $question_text
 * @property string|null $question_image
 * @property string $question_type
 * @property int|null $topic_id
 * @property int $created_by
 * @property bool $approved
 * @property mixed|null $explanation
 * @property mixed|null $answer
 * @property int $points
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\BlankAnswer|null $blankAnswer
 * @property-read \App\Models\User $createdBy
 * @property-read \App\Models\User $creator
 * @property-read \App\Models\EssayAnswer|null $essayAnswer
 * @property-read \App\Models\Exam|null $exam
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\QuestionImage> $images
 * @property-read int|null $images_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\MatchingPair> $matchingPairs
 * @property-read int|null $matching_pairs_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\QuestionOption> $options
 * @property-read int|null $options_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\QuestionOption> $questionOptions
 * @property-read int|null $question_options_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\StudentAnswer> $studentAnswers
 * @property-read int|null $student_answers_count
 * @property-read \App\Models\Topic|null $topic
 *
 * @method static \Illuminate\Database\Eloquent\Builder|Question newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Question newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Question query()
 * @method static \Illuminate\Database\Eloquent\Builder|Question whereAnswer($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Question whereApproved($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Question whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Question whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Question whereExplanation($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Question whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Question wherePoints($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Question whereQuestionImage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Question whereQuestionText($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Question whereQuestionType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Question whereTopicId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Question whereUpdatedAt($value)
 *
 * @mixin \Eloquent
 */
class Question extends Model
{
    use HasFactory;

    protected static function booted()
    {
        static::saved(function ($question) {
            if ($question->exam_id) {
                try {
                    // Automatically link to exam in pivot table using raw DB to avoid relationship loading issues
                    $exists = \Illuminate\Support\Facades\DB::table('exam_questions')
                        ->where('exam_id', $question->exam_id)
                        ->where('question_id', $question->id)
                        ->exists();

                    if (!$exists) {
                        \Illuminate\Support\Facades\DB::table('exam_questions')->insertOrIgnore([
                            'exam_id' => $question->exam_id,
                            'question_id' => $question->id,
                            'points' => $question->points ?? 1,
                            'order_number' => $question->order_number ?? 0,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                } catch (\Throwable $e) {
                    // Silently fail to ensure the main save operation completes (e.g. table missing)
                }
            }
        });
    }

    protected $fillable = [
        'question_text',
        'question_image',
        'question_type',
        'exam_id',
        'topic_id',
        'sub_topic_id', // NEW: Primary curriculum anchor
        'course_id', // Legacy (kept for backward compatibility)
        'chapter_id', // Legacy (kept for backward compatibility)
        'difficulty', // NEW: Admin-controlled
        'domain', // NEW
        'difficulty_level', // Legacy (kept for analytics)
        'year_relevance',
        'answer',
        'explanation',
        'points',
        'created_by',
        'approved',
        'images',
        'related_questions',
        'order_number',
        'passage_id',
        'group_id',
    ];

    protected $casts = [
        'approved' => 'boolean',
        'question_text' => \App\Casts\ConditionalEncryption::class,
        'answer' => \App\Casts\ConditionalEncryption::class,
        'explanation' => \App\Casts\ConditionalEncryption::class,
    ];

    // NEW: SubTopic relationship (primary curriculum anchor)
    public function subTopic()
    {
        return $this->belongsTo(SubTopic::class, 'sub_topic_id');
    }

    // Keep legacy relationships for backward compatibility
    public function topic()
    {
        return $this->belongsTo(Topic::class, 'topic_id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function chapter()
    {
        return $this->belongsTo(Chapter::class);
    }

    public function blueprintAreas()
    {
        return $this->belongsToMany(BlueprintArea::class, 'blueprint_question')
            ->withPivot(['competency_id', 'weight'])
            ->withTimestamps();
    }

    public function blueprintCompetencies()
    {
        return $this->belongsToMany(BlueprintCompetency::class, 'blueprint_question', 'question_id', 'competency_id')
            ->withPivot(['blueprint_area_id', 'weight'])
            ->withTimestamps();
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the passage that this question belongs to.
     */
    public function passage()
    {
        return $this->belongsTo(Passage::class, 'passage_id');
    }

    /**
     * Get the group that this question belongs to.
     */
    public function group()
    {
        return $this->belongsTo(QuestionGroup::class, 'group_id');
    }

    /**
     * Get all of the question's instructions.
     */
    public function instructions()
    {
        return $this->morphMany(Instruction::class, 'context');
    }

    /**
     * Alias for createdBy relationship for backward compatibility.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function options()
    {
        return $this->hasMany(QuestionOption::class, 'question_id');
    }

    /**
     * Alias for options relationship for backward compatibility.
     */
    public function questionOptions()
    {
        return $this->hasMany(QuestionOption::class, 'question_id');
    }

    /**
     * Get the exam that this question belongs to.
     */
    public function exams()
    {
        return $this->belongsToMany(Exam::class, 'exam_questions', 'question_id', 'exam_id')
            ->withPivot('order_number', 'points');
    }

    /**
     * Get the exam that this question belongs to.
     */
    public function exam()
    {
        return $this->belongsTo(Exam::class, 'exam_id');
    }

    public function studentAnswers()
    {
        return $this->hasMany(StudentAnswer::class, 'question_id');
    }

    /**
     * Get the images for this question.
     */
    public function images()
    {
        return $this->hasMany(QuestionImage::class, 'question_id');
    }

    /**
     * Get the essay answer for this question.
     */
    public function essayAnswer()
    {
        return $this->hasOne(EssayAnswer::class, 'question_id');
    }

    /**
     * Get the blank answer for this question.
     */
    public function blankAnswer()
    {
        return $this->hasOne(BlankAnswer::class, 'question_id');
    }

    /**
     * Get the matching pairs for this question.
     */
    public function matchingPairs()
    {
        return $this->hasMany(MatchingPair::class, 'question_id');
    }

    /**
     * Get the stats for this question.
     */
    public function questionStats()
    {
        return $this->hasOne(QuestionStat::class, 'question_id');
    }

    /**
     * Get the difficulty index for this question.
     */
    public function getDifficultyIndexAttribute()
    {
        $stats = $this->questionStats;
        if (! $stats || $stats->total_attempts == 0) {
            return null;
        }

        return $stats->correct_answers / $stats->total_attempts;
    }

    /**
     * Get the difficulty level for this question.
     */
    public function getDifficultyLevelAttribute()
    {
        $index = $this->difficulty_index;

        if ($index === null) {
            return 'unknown';
        }

        if ($index >= 0.75) {
            return 'easy';
        } elseif ($index >= 0.40) {
            return 'medium';
        } else {
            return 'hard';
        }
    }
}
