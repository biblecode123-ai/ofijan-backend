<?php

namespace App\Services;

use App\Services\Analytics\ValidAnswers;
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
        $minimum = (int) config('insights.thresholds.difficulty_min_first_attempts', 30);

        return app(ValidAnswers::class)->firstAnswerTotals()->keyBy('question_id')->map(function ($row) use ($minimum) {
            $students = (int) $row->students;
            $rate = round((int) $row->correct / $students * 100, 2);
            $level = $rate >= config('insights.difficulty.easy_at', 70) ? 'Easy'
                : ($rate >= config('insights.difficulty.medium_at', 40) ? 'Medium' : 'Hard');

            return [
                'first_attempts' => $students,
                'correct' => (int) $row->correct,
                'rate' => $rate,
                'level' => $students >= $minimum ? $level : 'Not enough data',
                'reliable' => $students >= $minimum,
            ];
        });
    }
}
