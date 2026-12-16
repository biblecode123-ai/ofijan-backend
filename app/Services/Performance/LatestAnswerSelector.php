<?php

namespace App\Services\Performance;

use Illuminate\Support\Collection;

/**
 * Picks one answer per question for a student's performance totals.
 *
 * A student who retries an exam answers the same question again in a new
 * attempt. Overall totals and accuracy must count that question once, so this
 * keeps the most recent answered response per question (the latest attempt,
 * then the latest answer time, then the highest row id). Every attempt and
 * every answer row stays in the database; only the totals change.
 *
 * An answer row with no selected option and no text is "unanswered". It never
 * counts as incorrect. A question only counts as unanswered when the student
 * never answered it in any attempt.
 *
 * Pure PHP so it can be unit tested without a database.
 */
class LatestAnswerSelector
{
    /**
     * @param  iterable  $answers  student_answers rows (models or objects) with
     *                              id, attempt_id, question_id, selected_option_id,
     *                              selected_option, answer_text, answered_at
     * @param  array<int|string, int|string|null>  $attemptOrder  attempt_id => sortable
     *                              completion value (timestamp or date string)
     * @return array{
     *     latest: Collection,
     *     answer_rows: int,
     *     answered_rows: int,
     *     unanswered_questions: int,
     *     retried_questions: int
     * }
     */
    public static function select(iterable $answers, array $attemptOrder): array
    {
        $answerRows = 0;
        $answeredRows = 0;
        $latest = [];
        $latestKey = [];
        $answeredCountPerQuestion = [];
        $seenUnanswered = [];

        foreach ($answers as $answer) {
            $answerRows++;
            $questionId = (int) $answer->question_id;

            if (self::isUnanswered($answer)) {
                $seenUnanswered[$questionId] = true;
                continue;
            }

            $answeredRows++;
            $answeredCountPerQuestion[$questionId] = ($answeredCountPerQuestion[$questionId] ?? 0) + 1;

            $key = [
                self::sortable($attemptOrder[$answer->attempt_id] ?? null),
                self::sortable($answer->answered_at ?? null),
                (int) ($answer->id ?? 0),
            ];

            if (! isset($latestKey[$questionId]) || $key > $latestKey[$questionId]) {
                $latestKey[$questionId] = $key;
                $latest[$questionId] = $answer;
            }
        }

        $unansweredQuestions = 0;
        foreach (array_keys($seenUnanswered) as $questionId) {
            if (! isset($latest[$questionId])) {
                $unansweredQuestions++;
            }
        }

        $retried = 0;
        foreach ($answeredCountPerQuestion as $count) {
            if ($count > 1) {
                $retried++;
            }
        }

        return [
            'latest' => collect($latest),
            'answer_rows' => $answerRows,
            'answered_rows' => $answeredRows,
            'unanswered_questions' => $unansweredQuestions,
            'retried_questions' => $retried,
        ];
    }

    /**
     * True when the row holds no answer at all (an empty autosave or a
     * question sent back with nothing chosen).
     */
    public static function isUnanswered($answer): bool
    {
        if (! empty($answer->selected_option_id)) {
            return false;
        }

        $option = $answer->selected_option ?? null;
        if ($option !== null && trim((string) $option) !== '') {
            return false;
        }

        $text = $answer->answer_text ?? null;
        if ($text === null) {
            return true;
        }

        $text = trim((string) $text);

        return $text === '' || $text === '[]' || $text === '{}' || $text === 'null';
    }

    private static function sortable($value): string
    {
        if ($value === null || $value === '') {
            return '';
        }

        if ($value instanceof \DateTimeInterface) {
            return $value->format('Y-m-d H:i:s.u');
        }

        if (is_int($value) || ctype_digit((string) $value)) {
            return date('Y-m-d H:i:s', (int) $value) . '.000000';
        }

        $time = strtotime((string) $value);

        return $time === false ? (string) $value : date('Y-m-d H:i:s', $time) . '.000000';
    }
}
