<?php

namespace App\Services;

use App\Models\User;

/**
 * Anonymous comparison with a group of at least 20 students who each have
 * enough evidence. Below that nothing is shown, not even the group's size.
 */
class StudentPeerComparisonInsightService
{
    public function __construct(private readonly StudentMasteryInsightService $mastery)
    {
    }

    public function minCohort(): int
    {
        return (int) config('insights.thresholds.peer_min_students', 20);
    }

    /** Students of the same department. */
    public function compare(int $studentId): array
    {
        return $this->compareWithin('department_id', $studentId, 'No department set');
    }

    public function departmentAverage(int $studentId): array
    {
        return $this->compare($studentId);
    }

    /** Students of the same university. */
    public function universityComparison(int $studentId): array
    {
        return $this->compareWithin('university_id', $studentId, 'No university set');
    }

    private function compareWithin(string $column, int $studentId, string $missing): array
    {
        $group = User::whereKey($studentId)->value($column);
        if (! $group) {
            return $this->unavailable($missing);
        }

        $scores = $this->eligibleScores($column, (int) $group);
        if (! isset($scores[$studentId])) {
            return $this->unavailable('Answer at least 10 different questions first');
        }
        if (count($scores) < $this->minCohort()) {
            return $this->unavailable("Fewer than {$this->minCohort()} students can be compared");
        }

        $own = $scores[$studentId];

        return [
            'available' => true,
            'cohort_size' => count($scores),
            'reason' => null,
            'overall_percentile' => round(count(array_filter($scores, fn ($score) => $score <= $own)) / count($scores) * 100, 2),
            'average' => round(array_sum($scores) / count($scores), 2),
            'student_score' => round($own, 2),
            'course_percentiles' => [],
        ];
    }

    /**
     * Students without enough evidence are left out: counting them as 0 would
     * flatter everyone else.
     *
     * @return array<int, float>
     */
    private function eligibleScores(string $column, int $group): array
    {
        $scores = [];
        $ids = User::where($column, $group)
            ->whereHas('role', fn ($role) => $role->where('slug', 'student'))
            ->pluck('id');
        foreach ($ids as $id) {
            $mastery = $this->mastery->studentMastery((int) $id);
            if ($mastery['enough_data']) {
                $scores[(int) $id] = (float) $mastery['mastery'];
            }
        }

        return $scores;
    }

    private function unavailable(string $reason): array
    {
        return [
            'available' => false, 'cohort_size' => null, 'reason' => $reason,
            'overall_percentile' => null, 'average' => null, 'student_score' => null, 'course_percentiles' => [],
        ];
    }
}
