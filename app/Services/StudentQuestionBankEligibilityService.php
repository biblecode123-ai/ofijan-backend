<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * The canonical eligible question population for a student's department.
 *
 * A question belongs to a department through an approved curriculum mapping,
 * its primary course's course_department link, or a department exam it is
 * attached to. All paths return distinct question IDs.
 */
class StudentQuestionBankEligibilityService
{
    private const VIEW_ONLY = ['image', 'view_only', 'view-only'];

    public function eligibleQuestionIds(
        int $departmentId,
        ?int $courseId = null,
        ?int $chapterId = null,
        ?int $topicId = null,
        ?int $subtopicId = null
    ): Collection {
        if ($departmentId <= 0) {
            return collect();
        }

        $hasLocationFilter = $courseId !== null || $chapterId !== null
            || $topicId !== null || $subtopicId !== null;
        $hasCourseDepartment = Schema::hasTable('course_department');
        $hasMappings = Schema::hasTable('question_curriculum_mappings');

        $query = DB::table('questions as q')
            ->where('q.approved', true)
            ->whereNull('q.deleted_at')
            ->where(function ($type) {
                $type->whereNull('q.question_type')
                    ->orWhereNotIn('q.question_type', self::VIEW_ONLY);
            })
            ->where(function ($visualization) {
                $visualization->whereNull('q.visualization_type')
                    ->orWhereNotIn('q.visualization_type', ['view_only', 'view-only']);
            })
            ->where(function ($department) use (
                $departmentId,
                $courseId,
                $chapterId,
                $topicId,
                $subtopicId,
                $hasLocationFilter,
                $hasCourseDepartment,
                $hasMappings
            ) {
                // Legacy/primary curriculum location.
                if ($hasCourseDepartment) {
                    $department->where(function ($primary) use (
                        $departmentId,
                        $courseId,
                        $chapterId,
                        $topicId,
                        $subtopicId
                    ) {
                        $primary->whereExists(function ($pivot) use ($departmentId) {
                            $pivot->selectRaw('1')
                                ->from('course_department as cd')
                                ->whereColumn('cd.course_id', 'q.course_id')
                                ->where('cd.department_id', $departmentId);
                        });
                        $this->applyLocationFilters($primary, 'q', $courseId, $chapterId, $topicId, $subtopicId);
                    });
                }

                // Every approved primary or secondary curriculum mapping.
                if ($hasMappings) {
                    $department->orWhereExists(function ($mapping) use (
                        $departmentId,
                        $courseId,
                        $chapterId,
                        $topicId,
                        $subtopicId,
                        $hasCourseDepartment
                    ) {
                        $mapping->selectRaw('1')
                            ->from('question_curriculum_mappings as qcm')
                            ->whereColumn('qcm.question_id', 'q.id')
                            ->where('qcm.status', 'approved')
                            ->where(function ($mappingDepartment) use ($departmentId, $hasCourseDepartment) {
                                $mappingDepartment->where('qcm.department_id', $departmentId);
                                if ($hasCourseDepartment) {
                                    $mappingDepartment->orWhereExists(function ($pivot) use ($departmentId) {
                                        $pivot->selectRaw('1')
                                            ->from('course_department as cd')
                                            ->whereColumn('cd.course_id', 'qcm.course_id')
                                            ->where('cd.department_id', $departmentId);
                                    });
                                }
                            });
                        $this->applyLocationFilters($mapping, 'qcm', $courseId, $chapterId, $topicId, $subtopicId);
                    });
                }

                // Some valid legacy questions are attached directly to a
                // department exam and have no curriculum mapping. Include
                // those only for the unfiltered department-wide bank.
                if (!$hasLocationFilter) {
                    $department->orWhereExists(function ($examQuestion) use ($departmentId) {
                        $examQuestion->selectRaw('1')
                            ->from('exam_questions as eq')
                            ->join('exams as e', 'e.id', '=', 'eq.exam_id')
                            ->whereColumn('eq.question_id', 'q.id')
                            ->where('e.department_id', $departmentId);
                    });
                }
            })
            ->select('q.id')
            ->distinct()
            ->orderBy('q.id');

        return $query->pluck('q.id')->map(fn ($id) => (int) $id)->values();
    }

    private function applyLocationFilters(
        $query,
        string $alias,
        ?int $courseId,
        ?int $chapterId,
        ?int $topicId,
        ?int $subtopicId
    ): void {
        if ($courseId !== null) $query->where($alias . '.course_id', $courseId);
        if ($chapterId !== null) $query->where($alias . '.chapter_id', $chapterId);
        if ($topicId !== null) $query->where($alias . '.topic_id', $topicId);
        if ($subtopicId !== null) $query->where($alias . '.sub_topic_id', $subtopicId);
    }
}
