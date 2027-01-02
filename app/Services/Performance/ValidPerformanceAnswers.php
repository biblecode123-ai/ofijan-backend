<?php

namespace App\Services\Performance;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

/**
 * The one set of rules for answers that count on the student performance page.
 *
 * Counts only graded answers (something chosen or written) to approved,
 * non-deleted, scoreable questions from completed, non-deleted exam attempts.
 * Skipped, ungraded, deleted and view-only questions never count.
 */
class ValidPerformanceAnswers
{
    public const VIEW_ONLY_TYPES = ['image', 'view_only', 'view-only'];

    public static function apply(
        Builder $query,
        string $answer = 'sa',
        string $attempt = 'ea',
        string $question = 'q'
    ): Builder {
        return $query
            ->whereNull("$answer.deleted_at")
            ->whereNull("$attempt.deleted_at")
            ->where("$attempt.status", 'completed')
            ->whereNotNull("$answer.is_correct")
            ->where("$question.approved", true)
            ->whereNull("$question.deleted_at")
            ->where(function ($type) use ($question) {
                $type->whereNull("$question.question_type")
                    ->orWhereNotIn("$question.question_type", self::VIEW_ONLY_TYPES);
            })
            ->where(function ($visualization) use ($question) {
                $visualization->whereNull("$question.visualization_type")
                    ->orWhereNotIn("$question.visualization_type", self::VIEW_ONLY_TYPES);
            })
            ->where(function ($answered) use ($answer) {
                $answered->whereNotNull("$answer.selected_option_id")
                    ->orWhereNotNull("$answer.selected_option")
                    ->orWhereRaw("TRIM(COALESCE($answer.answer_text, '')) <> ''");
            });
    }

    /**
     * Base query over student_answers with attempt and question joined.
     * Pass null to include every student (for question-level statistics).
     */
    public static function query(?int $studentId = null): Builder
    {
        $query = DB::table('student_answers as sa')
            ->join('exam_attempts as ea', 'ea.id', '=', 'sa.attempt_id')
            ->join('questions as q', 'q.id', '=', 'sa.question_id');

        if ($studentId !== null) {
            $query->where('ea.user_id', $studentId);
        }

        return self::apply($query);
    }
}
