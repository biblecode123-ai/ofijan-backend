<?php

namespace App\Services;

use App\Services\StudentMasteryInsightService;
use Illuminate\Support\Collection;

/**
 * Mastery grouped by Bloom level (from latest attempt per question).
 */
class StudentBloomInsightService
{
    protected StudentMasteryInsightService $mastery;

    public function __construct(StudentMasteryInsightService $mastery)
    {
        $this->mastery = $mastery;
    }

    /**
     * @return array<string, array{answered:int,correct:int,mastery:float|null}>
     */
    public function byBloom(int $studentId): array
    {
        $latest = $this->mastery->latestAnswersForStudent($studentId);
        $out = [];
        foreach ($latest->groupBy(function ($r) {
            return $r['bloom_level'] ?: 'Unspecified';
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
}
