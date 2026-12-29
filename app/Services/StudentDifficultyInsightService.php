<?php

namespace App\Services;

use App\Models\StudentAnswer;
use App\Models\StandaloneQuizAnswer;
use Illuminate\Support\Collection;

/**
 * Difficulty analysis.
 * Question difficulty is derived from first-attempt student correctness (>=30 students).
 * Student performance grouped by question difficulty level.
 */
class StudentDifficultyInsightService
{
    /**
     * Student performance grouped by the question's difficulty label.
     *
     * @return array<string, array{answered:int,correct:int,mastery:float|null}>
     */
    public function studentByDifficulty(int $studentId): array
    {
        // Reuse latest-answer collection shape from mastery service is not enough;
        // difficulty grouping uses the question's difficulty label on latest answers.
        $mastery = app(\App\Services\StudentMasteryInsightService::class);
        $latest = $mastery->latestAnswersForStudent($studentId);

        $out = [];
        foreach ($latest->groupBy(function ($r) {
            return $r['difficulty'] ?: 'Unspecified';
        }) as $level => $group) {
            $answered = $group->count();
            $correct = $group->where('is_correct', true)->count();
            $out[$level] = [
                'answered' => $answered,
                'correct' => $correct,
                'mastery' => $answered > 0 ? round(($correct / $answered) * 100, 2) : null,
            ];
        }
        return $out;
    }

    /**
     * Compute question difficulty from first attempts (>=30 distinct students).
     * Returns map question_id => ['first_attempts'=>int,'correct'=>int,'rate'=>float,'level'=>string].
     * Thresholds: 70+ Easy, 40-69 Medium, <40 Hard.
     */
    public function questionDifficulty(): Collection
    {
        // Collect first attempts per question across both pipelines.
        // A first attempt = the earliest answer row per (student, question).
        // Only eligible published non-view-only questions count.
        $eligibleIds = \App\Models\Question::query()
            ->where('approved', true)
            ->where(function ($qq) {
                $qq->whereNull('question_type')->orWhereNotIn('question_type', ['image', 'view_only', 'view-only']);
            })
            ->where(function ($qq) {
                $qq->whereNull('visualization_type')->orWhereNotIn('visualization_type', ['view_only', 'view-only']);
            })
            ->pluck('id')->all();
        $eligibleSet = array_flip($eligibleIds);

        $exam = StudentAnswer::query()
            ->select('student_answers.question_id', 'student_answers.is_correct', 'student_answers.answered_at', 'exam_attempts.user_id')
            ->join('exam_attempts', 'exam_attempts.id', '=', 'student_answers.attempt_id')
            ->get()
            ->filter(fn ($r) => isset($eligibleSet[(int) $r->question_id]));

        $standalone = StandaloneQuizAnswer::query()
            ->select('standalone_quiz_answers.question_id', 'standalone_quiz_answers.is_correct', 'standalone_quiz_answers.answered_at', 'standalone_quiz_attempts.user_id')
            ->join('standalone_quiz_attempts', 'standalone_quiz_attempts.id', '=', 'standalone_quiz_answers.attempt_id')
            ->get()
            ->filter(fn ($r) => isset($eligibleSet[(int) $r->question_id]));

        $all = $exam->concat($standalone);

        // Keep earliest per (user_id, question_id)
        $firsts = $all->groupBy(function ($r) {
            return $r->user_id . ':' . $r->question_id;
        })->map(function (Collection $g) {
            return $g->sortBy('answered_at')->first();
        });

        // Aggregate per question
        $agg = $firsts->groupBy('question_id')->map(function (Collection $g) {
            $attempts = $g->count();
            $correct = $g->where('is_correct', true)->count();
            $rate = $attempts > 0 ? round(($correct / $attempts) * 100, 2) : 0.0;
            if ($rate >= 70) $level = 'Easy';
            elseif ($rate >= 40) $level = 'Medium';
            else $level = 'Hard';
            return [
                'first_attempts' => $attempts,
                'correct' => $correct,
                'rate' => $rate,
                'level' => $attempts >= 30 ? $level : 'Not enough data',
                'reliable' => $attempts >= 30,
            ];
        });

        return $agg;
    }
}
