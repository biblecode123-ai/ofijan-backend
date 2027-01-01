<?php

namespace App\Services;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * The single source of truth for which questions belong to a student's
 * department. Shared by the department question-bank endpoint and practice
 * coverage so those features cannot silently use different membership rules.
 */
class StudentDepartmentQuestionBankScope
{
    public function forDepartment(int $departmentId): Builder
    {
        $hasMappings = Schema::hasTable('question_curriculum_mappings');
        $hasCourseDepartment = Schema::hasTable('course_department');
        $coursesHaveDepartmentId = Schema::hasColumn('courses', 'department_id');
        $examsHaveDeletedAt = Schema::hasColumn('exams', 'deleted_at');
        $examsHaveIsActive = Schema::hasColumn('exams', 'is_active');

        $questions = DB::table('questions as q')->whereNull('q.deleted_at');

        if ($hasMappings) {
            $mappingCourses = DB::table('question_curriculum_mappings')
                ->selectRaw("question_id, COALESCE(MIN(CASE WHEN role = 'primary' THEN course_id END), MIN(course_id)) as course_id")
                ->where('department_id', $departmentId)
                ->where('status', 'approved')
                ->groupBy('question_id');

            $questions->leftJoinSub($mappingCourses, 'department_mapping', function ($join) {
                $join->on('department_mapping.question_id', '=', 'q.id');
            });

            $questions->where(function ($scope) use ($departmentId, $hasCourseDepartment, $coursesHaveDepartmentId) {
                $scope->whereExists(function ($query) use ($departmentId, $hasCourseDepartment, $coursesHaveDepartmentId) {
                    $query->selectRaw('1')
                        ->from('question_curriculum_mappings as qcm')
                        ->whereColumn('qcm.question_id', 'q.id')
                        ->where('qcm.status', 'approved')
                        ->where(function ($departmentScope) use ($departmentId, $hasCourseDepartment, $coursesHaveDepartmentId) {
                            $departmentScope->where('qcm.department_id', $departmentId);

                            if ($hasCourseDepartment) {
                                $departmentScope->orWhereExists(function ($pivot) use ($departmentId) {
                                    $pivot->selectRaw('1')
                                        ->from('course_department as qcm_cd')
                                        ->whereColumn('qcm_cd.course_id', DB::raw('COALESCE(qcm.course_id, q.course_id)'))
                                        ->where('qcm_cd.department_id', $departmentId);
                                });
                            }

                            if ($coursesHaveDepartmentId) {
                                $departmentScope->orWhereExists(function ($course) use ($departmentId) {
                                    $course->selectRaw('1')
                                        ->from('courses as qcm_course')
                                        ->whereColumn('qcm_course.id', DB::raw('COALESCE(qcm.course_id, q.course_id)'))
                                        ->where('qcm_course.department_id', $departmentId);
                                });
                            }
                        });
                })->orWhere(function ($legacy) use ($departmentId, $hasCourseDepartment, $coursesHaveDepartmentId, $examsHaveDeletedAt, $examsHaveIsActive) {
                    $legacy->whereNotExists(function ($query) {
                        $query->selectRaw('1')
                            ->from('question_curriculum_mappings as qcm_any')
                            ->whereColumn('qcm_any.question_id', 'q.id');
                    });
                    $this->applyLegacyDepartmentScope(
                        $legacy,
                        $departmentId,
                        $hasCourseDepartment,
                        $coursesHaveDepartmentId,
                        $examsHaveDeletedAt,
                        $examsHaveIsActive
                    );
                });
            });
        } else {
            $this->applyLegacyDepartmentScope(
                $questions,
                $departmentId,
                $hasCourseDepartment,
                $coursesHaveDepartmentId,
                $examsHaveDeletedAt,
                $examsHaveIsActive
            );
        }

        return $questions;
    }

    /**
     * Questions actually eligible for student practice. This is the shared
     * denominator used by both the question-bank summary and coverage insight.
     */
    public function eligibleForPractice(int $departmentId): Builder
    {
        $query = $this->forDepartment($departmentId)
            ->where('q.approved', true);

        if (Schema::hasColumn('questions', 'question_type')) {
            $query->where(function ($scope) {
                $scope->whereNull('q.question_type')
                    ->orWhereNotIn('q.question_type', ['image', 'view_only', 'view-only']);
            });
        }

        if (Schema::hasColumn('questions', 'visualization_type')) {
            $query->where(function ($scope) {
                $scope->whereNull('q.visualization_type')
                    ->orWhereNotIn('q.visualization_type', ['view_only', 'view-only']);
            });
        }

        return $query;
    }

    /**
     * Course attribution for the department question-bank summary. A question
     * is attributed to its approved primary mapping, or first approved place
     * when it has no primary place; legacy questions use q.course_id.
     */
    public function courseIdExpression(): string
    {
        return Schema::hasTable('question_curriculum_mappings')
            ? 'COALESCE(department_mapping.course_id, q.course_id)'
            : 'q.course_id';
    }

    private function applyLegacyDepartmentScope(
        $query,
        int $departmentId,
        bool $hasCourseDepartment,
        bool $coursesHaveDepartmentId,
        bool $examsHaveDeletedAt,
        bool $examsHaveIsActive
    ): void {
        $query->where(function ($scope) use (
            $departmentId,
            $hasCourseDepartment,
            $coursesHaveDepartmentId,
            $examsHaveDeletedAt,
            $examsHaveIsActive
        ) {
            $hasSource = false;

            if ($hasCourseDepartment) {
                $scope->whereExists(function ($pivot) use ($departmentId) {
                    $pivot->selectRaw('1')
                        ->from('course_department as cd')
                        ->whereColumn('cd.course_id', 'q.course_id')
                        ->where('cd.department_id', $departmentId);
                });
                $hasSource = true;
            }

            if ($coursesHaveDepartmentId) {
                $method = $hasSource ? 'orWhereExists' : 'whereExists';
                $scope->{$method}(function ($course) use ($departmentId) {
                    $course->selectRaw('1')
                        ->from('courses as cdept')
                        ->whereColumn('cdept.id', 'q.course_id')
                        ->where('cdept.department_id', $departmentId);
                });
                $hasSource = true;
            }

            if (Schema::hasTable('exam_questions') && Schema::hasTable('exams')) {
                $method = $hasSource ? 'orWhereExists' : 'whereExists';
                $scope->{$method}(function ($exam) use ($departmentId, $examsHaveDeletedAt, $examsHaveIsActive) {
                    $exam->selectRaw('1')
                        ->from('exam_questions as eq')
                        ->join('exams as e', 'e.id', '=', 'eq.exam_id')
                        ->whereColumn('eq.question_id', 'q.id')
                        ->where('e.department_id', $departmentId);
                    if ($examsHaveIsActive) {
                        $exam->where('e.is_active', 1);
                    }
                    if ($examsHaveDeletedAt) {
                        $exam->whereNull('e.deleted_at');
                    }
                });
                $hasSource = true;
            }

            if (! $hasSource) {
                $scope->whereRaw('1 = 0');
            }
        });
    }
}
