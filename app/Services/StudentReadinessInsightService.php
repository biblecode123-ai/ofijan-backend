<?php

namespace App\Services;

use App\Models\Blueprint;
use App\Models\BlueprintTheme;
use App\Models\User;
use App\Services\StudentMasteryInsightService;
use App\Services\StudentCoverageInsightService;
use Illuminate\Support\Facades\Config;

/**
 * Blueprint-weighted readiness:
 * readiness = sum(course mastery * course weight) / sum(configured course weights).
 * Unpracticed courses count as 0 mastery. Missing/invalid weights => unavailable.
 */
class StudentReadinessInsightService
{
    protected StudentMasteryInsightService $mastery;
    protected StudentCoverageInsightService $coverage;

    public function __construct(StudentMasteryInsightService $mastery, StudentCoverageInsightService $coverage)
    {
        $this->mastery = $mastery;
        $this->coverage = $coverage;
    }

    /**
     * Resolve the blueprint for a department and optional year.
     */
    public function resolveBlueprint(int $departmentId, ?int $year = null): ?Blueprint
    {
        $q = Blueprint::query()->where('department_id', $departmentId);
        if ($year !== null) {
            $q->where('academic_year_ec', $year);
        } else {
            // The one marked active applies, however old it is.
            $q->where('is_active', true);
        }
        return $q->orderByDesc('published_date')->orderByDesc('id')->first();
    }

    /**
     * @return array{available:bool,readiness:float|null,coverage:float|null,courses:array,reason:?string}
     */
    public function readinessForStudent(int $studentId, ?int $departmentId = null, ?int $year = null): array
    {
        $user = User::find($studentId);
        if ($departmentId === null) {
            $departmentId = $user ? $user->department_id : null;
        }
        if (! $departmentId) {
            return ['available' => false, 'readiness' => null, 'coverage' => null, 'courses' => [], 'reason' => 'No department set'];
        }

        $blueprint = $this->resolveBlueprint((int) $departmentId, $year);
        if (! $blueprint) {
            return ['available' => false, 'readiness' => null, 'coverage' => null, 'courses' => [], 'reason' => 'No blueprint configured'];
        }

        // BlueprintCourse is reached through BlueprintTheme.
        $bcs = \App\Models\BlueprintCourse::query()
            ->whereHas('theme', function ($q) use ($blueprint) {
                $q->where('blueprint_id', $blueprint->id);
            })
            ->with('course:id,name')
            ->get();

        $weights = [];
        $missingWeight = false;
        $invalidWeight = false;
        foreach ($bcs as $bc) {
            if (! $bc->course_id) continue;
            if ($bc->weight_percentage === null) {
                $missingWeight = true;
                continue;
            }
            $w = (float) $bc->weight_percentage;
            if ($w < 0) {
                $invalidWeight = true;
            }
            $weights[(int) $bc->course_id] = ($weights[(int) $bc->course_id] ?? 0) + $w;
        }

        if ($missingWeight) {
            return ['available' => false, 'readiness' => null, 'coverage' => null, 'courses' => [], 'reason' => 'Missing blueprint weight'];
        }
        if ($invalidWeight) {
            return ['available' => false, 'readiness' => null, 'coverage' => null, 'courses' => [], 'reason' => 'Invalid blueprint weight'];
        }
        if (empty($weights)) {
            return ['available' => false, 'readiness' => null, 'coverage' => null, 'courses' => [], 'reason' => 'No course weights configured'];
        }

        $totalWeight = array_sum($weights);
        if ($totalWeight <= 0) {
            return ['available' => false, 'readiness' => null, 'coverage' => null, 'courses' => [], 'reason' => 'Invalid weights (sum zero)'];
        }

        $weightedSum = 0.0;
        $courses = [];
        $weightedCoverageSum = 0.0;
        $coverageWeight = 0.0;
        $coverageComplete = true;
        $insufficientCourses = [];
        $lowInventoryCourses = [];
        foreach ($weights as $courseId => $w) {
            $m = $this->mastery->studentMastery($studentId, $courseId);
            $courseMastery = $m['enough_data'] ? (float) $m['mastery'] : 0.0;
            $weightedSum += $courseMastery * $w;
            $cov = $this->coverage->coverageForStudent($studentId, $courseId);
            if (! $m['enough_data']) {
                $insufficientCourses[] = (int) $courseId;
            }
            // low inventory check
            $inv = $this->coverage->courseInventory($courseId);
            if (! empty($inv)) {
                $lowInventoryCourses[] = (int) $courseId;
            }
            $courses[] = [
                'course_id' => $courseId,
                'weight' => $w,
                'mastery' => $m['enough_data'] ? $m['mastery'] : null,
                'answered' => $m['answered'],
                'coverage' => $cov['coverage'],
                'insufficient_evidence' => ! $m['enough_data'],
            ];
            if ($cov['coverage'] !== null) {
                $weightedCoverageSum += (float) $cov['coverage'] * $w;
                $coverageWeight += $w;
            } else {
                $coverageComplete = false;
            }
        }

        $readiness = round($weightedSum / $totalWeight, 2);
        // Keep the department coverage figure on the same blueprint weighting
        // as readiness. Do not show a partial average if any blueprint course
        // has no measurable question-bank denominator.
        $overallCoverage = $coverageComplete && $coverageWeight > 0
            ? round($weightedCoverageSum / $coverageWeight, 2)
            : null;

        return [
            'available' => true,
            'readiness' => $readiness,
            'coverage' => $overallCoverage,
            'courses' => $courses,
            'insufficient_evidence_courses' => $insufficientCourses,
            'low_inventory_courses' => $lowInventoryCourses,
            'reason' => null,
        ];
    }
}
