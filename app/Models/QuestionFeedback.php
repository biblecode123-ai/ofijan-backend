<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuestionFeedback extends Model
{
    protected $table = 'question_feedback';

    protected $fillable = [
        'user_id',
        'question_id',
        'exam_attempt_id',
        'feedback_type',
        'comment',
    ];

    protected $casts = [
        'resolved_at' => 'datetime',
    ];

    public const TYPES = ['wrong_answer', 'unclear', 'typo', 'difficult', 'easy', 'other'];

    public const STATUSES = ['pending', 'resolved'];

    private static ?bool $hasReviewColumns = null;

    /**
     * True once the review migration (status, admin_notes, resolved_at) has
     * run. Before that every report reads as pending and can't be resolved.
     */
    public static function hasReviewColumns(): bool
    {
        if (static::$hasReviewColumns === null) {
            try {
                static::$hasReviewColumns = \Illuminate\Support\Facades\Schema::hasColumn('question_feedback', 'status');
            } catch (\Throwable $e) {
                static::$hasReviewColumns = false;
            }
        }

        return static::$hasReviewColumns;
    }

    /** For tests that change the schema. */
    public static function forgetSchemaCache(): void
    {
        static::$hasReviewColumns = null;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function question()
    {
        return $this->belongsTo(Question::class);
    }

    public function examAttempt()
    {
        return $this->belongsTo(ExamAttempt::class);
    }
}
