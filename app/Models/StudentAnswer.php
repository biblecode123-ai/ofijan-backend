<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * App\Models\StudentAnswer
 *
 * @property int $id
 * @property int $attempt_id
 * @property int $question_id
 * @property string|null $selected_option
 * @property bool $is_correct
 * @property int|null $points
 * @property \Illuminate\Support\Carbon|null $answered_at
 * @property int|null $selected_option_id
 * @property string|null $answer_text
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\ExamAttempt $attempt
 * @property-read \App\Models\Question $question
 * @property-read \App\Models\QuestionOption|null $selectedOption
 * @method static \Illuminate\Database\Eloquent\Builder|StudentAnswer newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|StudentAnswer newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|StudentAnswer query()
 * @method static \Illuminate\Database\Eloquent\Builder|StudentAnswer whereAnswerText($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentAnswer whereAnsweredAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentAnswer whereAttemptId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentAnswer whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentAnswer whereIsCorrect($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentAnswer wherePoints($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentAnswer whereQuestionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentAnswer whereSelectedOption($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StudentAnswer whereSelectedOptionId($value)
 * @mixin \Eloquent
 */
class StudentAnswer extends Model
{
    use HasFactory, SoftDeletes;

    public $timestamps = false;

    protected $fillable = [
        'attempt_id',
        'question_id',
        'selected_option',
        'selected_option_id',
        'answer_text',
        'is_correct',
        'points',
        'graded_at',
        'graded_by',
        'answered_at',
        'time_taken_seconds',
        'confidence_level',
        'metadata',
        'initial_selected_option_id',
        'answer_change_count',
        'first_answered_at',
        'question_snapshot',
        'question_revision_id',
        'version',
        'last_synced_at',
    ];

    protected $casts = [
        'is_correct' => 'boolean',
        'time_taken_seconds' => 'integer',
        'confidence_level' => 'integer',
        'metadata' => 'array',
        'answer_change_count' => 'integer',
        'first_answered_at' => 'datetime',
        'question_snapshot' => 'array',
        'points' => 'integer',
        'answered_at' => 'datetime',
        'graded_at' => 'datetime',
        'graded_by' => 'integer',
        'time_taken_seconds' => 'integer',
        'confidence_level' => 'integer',
        'metadata' => 'array',
        'version' => 'integer',
        'last_synced_at' => 'datetime',
    ];

    public function attempt()
    {
        return $this->belongsTo(ExamAttempt::class, 'attempt_id');
    }

    public function question()
    {
        return $this->belongsTo(Question::class, 'question_id');
    }

    public function selectedOption()
    {
        return $this->belongsTo(QuestionOption::class, 'selected_option_id');
    }

    /**
     * Evaluate the answer correctness based on question type.
     *
     * @return bool
     */
    public function evaluate()
    {
        $question = $this->question;
        
        if (!$question) {
            return false;
        }

        // Handle multiple choice questions
        if ($question->question_type === 'multiple_choice' || $question->question_type === 'mcq') {
            $correctOptions = $question->options()->where('is_correct', true)->pluck('id')->sort()->values()->all();

            // Multiple-correct answers
            if (count($correctOptions) > 1) {
                $selectedIds = [];
                if (!empty($this->answer_text)) {
                    $decoded = json_decode($this->answer_text, true);
                    if (is_array($decoded)) {
                        $selectedIds = array_map('intval', $decoded);
                    } else {
                        $selectedIds = array_map('intval', array_filter(explode(',', $this->answer_text)));
                    }
                } elseif ($this->selected_option_id) {
                    $selectedIds = [(int) $this->selected_option_id];
                }
                sort($selectedIds);
                return $selectedIds === $correctOptions;
            }

            if ($this->selected_option_id) {
                $correctOption = $question->options()->where('is_correct', true)->first();
                if ($correctOption && $correctOption->id == $this->selected_option_id) {
                    return true;
                }
            }
        }
        
        // Handle true/false questions
        if ($question->question_type === 'true_false') {
            $correctOption = $question->options()->where('is_correct', true)->first();
            if ($correctOption && $correctOption->id == $this->selected_option_id) {
                return true;
            }
        }
        
        // Handle fill-in-the-blank questions - compare answer text
        if ($question->question_type === 'blank') {
            if ($this->answer_text && $question->answer) {
                // Case-insensitive comparison, trim whitespace
                return strtolower(trim($this->answer_text)) === strtolower(trim($question->answer));
            }
        }
        
        // Handle matching questions
        if ($question->question_type === 'matching') {
            if (!empty($this->answer_text)) {
                $studentMatches = json_decode($this->answer_text, true);

                // Try new matching_data format first
                if ($question->matching_data && is_array($studentMatches)) {
                    $matchingData = $question->matching_data;
                    $leftItems = $matchingData['left_items'] ?? [];
                    $rightOptions = $matchingData['right_options'] ?? [];

                    if (!empty($leftItems) && !empty($rightOptions)) {
                        // Calculate correct matches
                        $correctCount = 0;
                        $totalItems = count($leftItems);

                        foreach ($leftItems as $leftItem) {
                            $leftText = trim($leftItem['text']);
                            $correctOptionId = $leftItem['correct_option_id'] ?? null;

                            if ($correctOptionId !== null && isset($rightOptions[$correctOptionId])) {
                                $correctRightText = trim($rightOptions[$correctOptionId]['text']);
                                $studentRightText = $studentMatches[$leftText] ?? null;

                                if ($studentRightText && trim($studentRightText) === $correctRightText) {
                                    $correctCount++;
                                }
                            }
                        }

                        // Store partial credit for calculatePoints() to use
                        $this->metadata = array_merge(
                            is_array($this->metadata) ? $this->metadata : [],
                            ['matching_correct_count' => $correctCount, 'matching_total_items' => $totalItems]
                        );

                        // Consider it correct if all items match (for backward compatibility)
                        return $correctCount === $totalItems;
                    }
                }

                // Current CMS pair questions store their canonical mapping
                // in matching_pairs rather than questions.matching_data. Grade
                // the submitted left-text => right-text map directly and retain
                // partial-credit metadata for calculatePoints().
                $storedPairs = $question->matchingPairs()->get();
                if ($storedPairs->isNotEmpty()) {
                    $correctCount = 0;
                    $totalItems = $storedPairs->count();
                    foreach ($storedPairs as $pair) {
                        $studentRightText = $studentMatches[trim($pair->left_item)] ?? null;
                        if ($studentRightText !== null
                            && strtolower(trim((string) $studentRightText)) === strtolower(trim((string) $pair->right_item))) {
                            $correctCount++;
                        }
                    }
                    $this->metadata = array_merge(
                        is_array($this->metadata) ? $this->metadata : [],
                        ['matching_correct_count' => $correctCount, 'matching_total_items' => $totalItems]
                    );
                    return $correctCount === $totalItems;
                }

                // Fallback to legacy matching_pairs format
                if (!empty($question->answer)) {
                    $correctMatches = json_decode($question->answer, true);
                    if (is_array($studentMatches) && is_array($correctMatches)) {
                        ksort($studentMatches);
                        ksort($correctMatches);
                        if ($studentMatches === $correctMatches) {
                            return true;
                        }
                    }
                    if (strtolower(trim($this->answer_text)) === strtolower(trim($question->answer))) {
                        return true;
                    }
                }
            }
            // Otherwise can be graded manually by teacher/admin
            return false;
        }
        
        // Handle text/essay answers (requires manual evaluation)
        if ($question->question_type === 'text' || $question->question_type === 'essay') {
            return false;
        }

        return false;
    }

    /**
     * Calculate points earned for this answer.
     *
     * @return int
     */
    public function calculatePoints(?int $maxPointsOverride = null)
    {
        // New attempts use the point value frozen at attempt start. Older
        // attempts retain the legacy exam_questions pivot fallback.
        if ($maxPointsOverride !== null) {
            $maxPoints = max(1, $maxPointsOverride);
        } else {
            $examQuestion = ExamQuestion::where('exam_id', $this->attempt->exam_id)
                ->where('question_id', $this->question_id)
                ->first();
            $maxPoints = $examQuestion ? $examQuestion->points : 1;
        }

        // Handle partial credit for matching questions
        if ($this->question && $this->question->question_type === 'matching') {
            $metadata = is_array($this->metadata) ? $this->metadata : [];
            $correctCount = $metadata['matching_correct_count'] ?? 0;
            $totalItems = $metadata['matching_total_items'] ?? 1;

            if ($totalItems > 0 && $correctCount > 0) {
                // Calculate partial credit: (correct / total) * max_points
                return (int) round(($correctCount / $totalItems) * $maxPoints);
            }
        }

        if (!$this->is_correct) {
            return 0;
        }

        return $maxPoints;
    }

    /** Whether student_answers.question_revision_id exists (cached per process). */
    private static ?bool $hasRevisionColumn = null;

    /** questions.current_revision_id by question id, for this request. */
    private static array $currentRevisionCache = [];

    /**
     * Record which version of the question the student answered. Runs on every
     * save that sets or changes the answer, so all answer paths are covered.
     */
    protected static function booted(): void
    {
        static::saving(function (StudentAnswer $answer) {
            if (! self::revisionColumnExists()) {
                return;
            }
            $answerChanged = ! $answer->exists
                || $answer->isDirty(['selected_option_id', 'selected_option', 'answer_text', 'question_id']);
            if (! $answerChanged || ! $answer->question_id) {
                return;
            }
            if ($answer->isDirty('question_revision_id') && $answer->question_revision_id) {
                return; // set explicitly by the caller
            }
            $answer->question_revision_id = self::currentRevisionId((int) $answer->question_id);
        });
    }

    private static function revisionColumnExists(): bool
    {
        if (self::$hasRevisionColumn === null) {
            try {
                self::$hasRevisionColumn = \Illuminate\Support\Facades\Schema::hasColumn('student_answers', 'question_revision_id')
                    && \Illuminate\Support\Facades\Schema::hasColumn('questions', 'current_revision_id');
            } catch (\Throwable $e) {
                self::$hasRevisionColumn = false;
            }
        }

        return self::$hasRevisionColumn;
    }

    private static function currentRevisionId(int $questionId): ?int
    {
        if (! array_key_exists($questionId, self::$currentRevisionCache)) {
            if (count(self::$currentRevisionCache) > 2000) {
                self::$currentRevisionCache = [];
            }
            $value = \Illuminate\Support\Facades\DB::table('questions')->where('id', $questionId)->value('current_revision_id');
            self::$currentRevisionCache[$questionId] = $value !== null ? (int) $value : null;
        }

        return self::$currentRevisionCache[$questionId];
    }

    /** For tests and long-running workers after a question is revised. */
    public static function forgetRevisionCache(?int $questionId = null): void
    {
        if ($questionId === null) {
            self::$currentRevisionCache = [];
            self::$hasRevisionColumn = null;
        } else {
            unset(self::$currentRevisionCache[$questionId]);
        }
    }
}
