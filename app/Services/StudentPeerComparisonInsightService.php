<?php

namespace App\Services;

use App\Models\User;
use App\Services\StudentMasteryInsightService;
use Illuminate\Support\Facades\Config;

/**
 * Peer comparisons. Requires >=20 eligible students in cohort.
 * Cohort = same department (and exam category/year where available).
 * Anonymized: no individual student identity or performance exposed.
 */
class StudentPeerComparisonInsightService
{
    protected StudentMasteryInsightService $mastery;

    public function __construct(StudentMasteryInsightService $mastery)
    {
        $this->mastery = $mastery;
    }

    public function minCohort(): int
    {
        return (int) Config::get('insights.thresholds.peer_min_students', 20);
    }

    /**
     * @return array{available:bool,cohort_size:int,reason:?string,overall_percentile:float|null,course_percentiles:array}
     */
    public function compare(int $studentId): array
    {
        $user = User::find($studentId);
        if (! $user || ! $user->department_id) {
            return ['available' => false, 'cohort_size' => 0, 'reason' => 'No department set', 'overall_percentile' => null, 'course_percentiles' => [], 'average' => null];
        }

        $cohortIds = User::query()
            ->where('department_id', $user->department_id)
            ->pluck('id')
            ->unique()
            ->values();

        $cohortSize = $cohortIds->count();
        if ($cohortSize < $this->minCohort()) {
            return ['available' => false, 'cohort_size' => $cohortSize, 'reason' => 'Insufficient cohort (need ' . $this->minCohort() . ')', 'overall_percentile' => null, 'course_percentiles' => [], 'average' => null];
        }

        // Compute overall mastery per cohort member
        $scores = [];
        foreach ($cohortIds as $sid) {
            $m = $this->mastery->studentMastery((int) $sid);
            $scores[(int) $sid] = $m['enough_data'] ? (float) $m['mastery'] : 0.0;
        }

        $studentScore = $scores[$studentId] ?? 0.0;
        $belowOrEqual = collect($scores)->filter(fn ($v) => $v <= $studentScore)->count();
        $percentile = round(($belowOrEqual / count($scores)) * 100, 2);
        $average = round((float) collect($scores)->avg(), 2);

        return [
            'available' => true,
            'cohort_size' => $cohortSize,
            'reason' => null,
            'overall_percentile' => $percentile,
            'average' => $average,
            'student_score' => round($studentScore, 2),
            'course_percentiles' => [],
        ];
    }

    /**
     * Department average comparison (insight 84).
     */
    public function departmentAverage(int $studentId): array
    {
        return $this->compare($studentId);
    }

    /**
     * University comparison (insight 85). Cohort = same university, >=20 students.
     */
    public function universityComparison(int $studentId): array
    {
        $user = User::find($studentId);
        if (! $user || ! $user->university_id) {
            return ['available' => false, 'cohort_size' => 0, 'reason' => 'No university set', 'overall_percentile' => null, 'average' => null, 'student_score' => null];
        }

        $cohortIds = User::query()
            ->where('university_id', $user->university_id)
            ->pluck('id')
            ->unique()
            ->values();

        $cohortSize = $cohortIds->count();
        if ($cohortSize < $this->minCohort()) {
            return ['available' => false, 'cohort_size' => $cohortSize, 'reason' => 'Insufficient cohort (need ' . $this->minCohort() . ')', 'overall_percentile' => null, 'average' => null, 'student_score' => null];
        }

        $scores = [];
        foreach ($cohortIds as $sid) {
            $m = $this->mastery->studentMastery((int) $sid);
            $scores[(int) $sid] = $m['enough_data'] ? (float) $m['mastery'] : 0.0;
        }

        $studentScore = $scores[$studentId] ?? 0.0;
        $belowOrEqual = collect($scores)->filter(fn ($v) => $v <= $studentScore)->count();
        $percentile = round(($belowOrEqual / count($scores)) * 100, 2);
        $average = round((float) collect($scores)->avg(), 2);

        return [
            'available' => true,
            'cohort_size' => $cohortSize,
            'reason' => null,
            'overall_percentile' => $percentile,
            'average' => $average,
            'student_score' => round($studentScore, 2),
        ];
    }
}
