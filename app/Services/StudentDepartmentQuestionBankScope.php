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
        $mappingHasDeletedAt = $hasMappings && Schema::hasColumn('question_curriculum_mappings', 'deleted_at');
        $hasCourseDepartment = Schema::hasTable('course_department');
        $coursesHaveDepartmentId = Schema::hasColumn('courses', 'department_id');
        $examsHaveDeletedAt = Schema::hasColumn('exams', 'deleted_at');
        $examsHaveIsActive = Schema::hasColumn('exams', 'is_active');

        $questions = DB::table('questions as q')->whereNull('q.deleted_at');

        if ($hasMappings) {
            // Preserve every approved curriculum location in this department.
            // Aggregations use COUNT(DISTINCT q.id), so department totals remain
            // unique while course/topic breakdowns can reflect secondary places.
            $mappingLocations = DB::table('question_curriculum_mappings as m')
                ->join('questions as mapped_q', 'mapped_q.id', '=', 'm.question_id')
                ->where('m.status', 'approved')
                ->when($mappingHasDeletedAt, fn ($query) => $query->whereNull('m.deleted_at'))
                ->where(function ($departmentScope) use ($departmentId, $hasCourseDepartment, $coursesHaveDepartmentId) {
                    $departmentScope->where('m.department_id', $departmentId);

                    if ($hasCourseDepartment) {
                        $departmentScope->orWhereExists(function ($pivot) use ($departmentId) {
                            $pivot->selectRaw('1')
                                ->from('course_department as qcm_cd')
                                ->whereColumn('qcm_cd.course_id', DB::raw('COALESCE(m.course_id, mapped_q.course_id)'))
                                ->where('qcm_cd.department_id', $departmentId);
                        });
                    }

                    if ($coursesHaveDepartmentId) {
                        $departmentScope->orWhereExists(function ($course) use ($departmentId) {
                            $course->selectRaw('1')
                                ->from('courses as qcm_course')
                                ->whereColumn('qcm_course.id', DB::raw('COALESCE(m.course_id, mapped_q.course_id)'))
                                ->where('qcm_course.department_id', $departmentId);
                        });
                    }
                })
                ->selectRaw(
                    "m.question_id, " .
                    "COALESCE(m.course_id, mapped_q.course_id) as course_id, " .
                    "COALESCE(m.chapter_id, mapped_q.chapter_id) as chapter_id, " .
                    "COALESCE(m.topic_id, mapped_q.topic_id) as topic_id, " .
                    "COALESCE(m.sub_topic_id, mapped_q.sub_topic_id) as sub_topic_id"
                )
                ->distinct();

            // Preserve the question's primary course as a curriculum location
            // even when older data has only a secondary approved mapping row.
            // Without this fallback, the mapping join can replace the primary
            // course with the secondary course and make the primary course's
            // count appear as zero.
            $primaryCourseLocations = DB::table('questions as primary_q')
                ->whereNotNull('primary_q.course_id')
                ->whereNull('primary_q.deleted_at')
                ->where(function ($departmentScope) use ($departmentId, $hasCourseDepartment, $coursesHaveDepartmentId) {
                    if ($hasCourseDepartment) {
                        $departmentScope->whereExists(function ($pivot) use ($departmentId) {
                            $pivot->selectRaw('1')
                                ->from('course_department as primary_cd')
                                ->whereColumn('primary_cd.course_id', 'primary_q.course_id')
                                ->where('primary_cd.department_id', $departmentId);
                        });
                    }

                    if ($coursesHaveDepartmentId) {
                        $method = $hasCourseDepartment ? 'orWhereExists' : 'whereExists';
                        $departmentScope->{$method}(function ($course) use ($departmentId) {
                            $course->selectRaw('1')
                                ->from('courses as primary_course')
                                ->whereColumn('primary_course.id', 'primary_q.course_id')
                                ->where('primary_course.department_id', $departmentId);
                        });
                    }
                })
                ->selectRaw(
                    'primary_q.id as question_id, primary_q.course_id, primary_q.chapter_id, ' .
                    'primary_q.topic_id, primary_q.sub_topic_id'
                );

            $mappingLocations->union($primaryCourseLocations);

            $questions->leftJoinSub($mappingLocations, 'department_mapping', function ($join) {
                $join->on('department_mapping.question_id', '=', 'q.id');
            });

            $questions->where(function ($scope) use ($departmentId, $hasCourseDepartment, $coursesHaveDepartmentId, $examsHaveDeletedAt, $examsHaveIsActive, $mappingHasDeletedAt) {
                $scope->whereExists(function ($query) use ($departmentId, $hasCourseDepartment, $coursesHaveDepartmentId, $mappingHasDeletedAt) {
                    $query->selectRaw('1')
                        ->from('question_curriculum_mappings as qcm')
                        ->whereColumn('qcm.question_id', 'q.id')
                        // Mapping status controls course attribution, not whether
                        // the underlying non-deleted question belongs to the department.
                        ->when($mappingHasDeletedAt, fn ($mapping) => $mapping->whereNull('qcm.deleted_at'))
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
                })->orWhere(function ($legacy) use ($departmentId, $hasCourseDepartment, $coursesHaveDepartmentId, $examsHaveDeletedAt, $examsHaveIsActive, $mappingHasDeletedAt) {
                    // A question may have approved mappings in another department. That
                    // must not suppress its legacy primary-course membership here.
                    // Fall back to q.course_id unless an approved mapping actually
                    // assigns this question to the student's department.
                    $legacy->whereNotExists(function ($query) use (
                        $departmentId,
                        $hasCourseDepartment,
                        $coursesHaveDepartmentId,
                        $mappingHasDeletedAt
                    ) {
                        $query->selectRaw('1')
                            ->from('question_curriculum_mappings as qcm_any')
                            ->whereColumn('qcm_any.question_id', 'q.id')
                            ->where('qcm_any.status', 'approved')
                            ->when($mappingHasDeletedAt, fn ($mapping) => $mapping->whereNull('qcm_any.deleted_at'))
                            ->where(function ($departmentScope) use ($departmentId, $hasCourseDepartment, $coursesHaveDepartmentId) {
                                $departmentScope->where('qcm_any.department_id', $departmentId);

                                if ($hasCourseDepartment) {
                                    $departmentScope->orWhereExists(function ($pivot) use ($departmentId) {
                                        $pivot->selectRaw('1')
                                            ->from('course_department as qcm_cd')
                                            ->whereColumn('qcm_cd.course_id', DB::raw('COALESCE(qcm_any.course_id, q.course_id)'))
                                            ->where('qcm_cd.department_id', $departmentId);
                                    });
                                }

                                if ($coursesHaveDepartmentId) {
                                    $departmentScope->orWhereExists(function ($course) use ($departmentId) {
                                        $course->selectRaw('1')
                                            ->from('courses as qcm_course')
                                            ->whereColumn('qcm_course.id', DB::raw('COALESCE(qcm_any.course_id, q.course_id)'))
                                            ->where('qcm_course.department_id', $departmentId);
                                    });
                                }
                            });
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
     * Approved curriculum locations for every question in a department.
     *
     * Returns question_id, course_id, chapter_id, topic_id, sub_topic_id rows.
     * A question can have several locations (one per approved mapping). Legacy
     * questions without mapping rows keep their primary curriculum columns.
     */
    public function locationsForDepartment(int $departmentId): Builder
    {
        $mappingHasDeletedAt = Schema::hasTable('question_curriculum_mappings')
            && Schema::hasColumn('question_curriculum_mappings', 'deleted_at');
        $hasCourseDepartment = Schema::hasTable('course_department');
        $coursesHaveDepartmentId = Schema::hasColumn('courses', 'department_id');

        if (! Schema::hasTable('question_curriculum_mappings')) {
            return $this->forDepartment($departmentId)
                ->selectRaw('q.id as question_id, q.course_id, q.chapter_id, q.topic_id, q.sub_topic_id')
                ->distinct();
        }

        $mappingLocations = DB::table('question_curriculum_mappings as qcm')
            ->join('questions as mapped_q', 'mapped_q.id', '=', 'qcm.question_id')
            ->where('qcm.status', 'approved')
            ->when($mappingHasDeletedAt, fn ($query) => $query->whereNull('qcm.deleted_at'))
            ->where(function ($departmentScope) use ($departmentId, $hasCourseDepartment, $coursesHaveDepartmentId) {
                $departmentScope->where('qcm.department_id', $departmentId);

                if ($hasCourseDepartment) {
                    $departmentScope->orWhereExists(function ($pivot) use ($departmentId) {
                        $pivot->selectRaw('1')
                            ->from('course_department as cd')
                            ->whereColumn('cd.course_id', DB::raw('COALESCE(qcm.course_id, mapped_q.course_id)'))
                            ->where('cd.department_id', $departmentId);
                    });
                }

                if ($coursesHaveDepartmentId) {
                    $departmentScope->orWhereExists(function ($course) use ($departmentId) {
                        $course->selectRaw('1')
                            ->from('courses as cdept')
                            ->whereColumn('cdept.id', DB::raw('COALESCE(qcm.course_id, mapped_q.course_id)'))
                            ->where('cdept.department_id', $departmentId);
                    });
                }
            })
            ->selectRaw(
                'qcm.question_id, ' .
                'COALESCE(qcm.course_id, mapped_q.course_id) as course_id, ' .
                'COALESCE(qcm.chapter_id, mapped_q.chapter_id) as chapter_id, ' .
                'COALESCE(qcm.topic_id, mapped_q.topic_id) as topic_id, ' .
                'COALESCE(qcm.sub_topic_id, mapped_q.sub_topic_id) as sub_topic_id'
            )
            ->distinct();

        $legacyCourseMembership = [];
        if ($hasCourseDepartment) {
            $legacyCourseMembership[] = "EXISTS (SELECT 1 FROM course_department AS legacy_cd WHERE legacy_cd.course_id = legacy_q.course_id AND legacy_cd.department_id = {$departmentId})";
        }
        if ($coursesHaveDepartmentId) {
            $legacyCourseMembership[] = "EXISTS (SELECT 1 FROM courses AS legacy_course WHERE legacy_course.id = legacy_q.course_id AND legacy_course.department_id = {$departmentId})";
        }
        $legacyCourseInDepartment = $legacyCourseMembership
            ? '(' . implode(' OR ', $legacyCourseMembership) . ')'
            : '0 = 1';

        $legacyLocations = DB::table('questions as legacy_q')
            ->whereIn('legacy_q.id', $this->forDepartment($departmentId)->select('q.id'))
            ->whereNotExists(function ($query) use ($departmentId, $hasCourseDepartment, $coursesHaveDepartmentId, $mappingHasDeletedAt) {
                $query->selectRaw('1')
                    ->from('question_curriculum_mappings as qcm_any')
                    ->whereColumn('qcm_any.question_id', 'legacy_q.id')
                    ->where('qcm_any.status', 'approved')
                    ->when($mappingHasDeletedAt, fn ($mapping) => $mapping->whereNull('qcm_any.deleted_at'))
                    ->where(function ($departmentScope) use ($departmentId, $hasCourseDepartment, $coursesHaveDepartmentId) {
                        $departmentScope->where('qcm_any.department_id', $departmentId);

                        if ($hasCourseDepartment) {
                            $departmentScope->orWhereExists(function ($pivot) use ($departmentId) {
                                $pivot->selectRaw('1')
                                    ->from('course_department as qcm_cd')
                                    ->whereColumn('qcm_cd.course_id', DB::raw('COALESCE(qcm_any.course_id, legacy_q.course_id)'))
                                    ->where('qcm_cd.department_id', $departmentId);
                            });
                        }

                        if ($coursesHaveDepartmentId) {
                            $departmentScope->orWhereExists(function ($course) use ($departmentId) {
                                $course->selectRaw('1')
                                    ->from('courses as qcm_course')
                                    ->whereColumn('qcm_course.id', DB::raw('COALESCE(qcm_any.course_id, legacy_q.course_id)'))
                                    ->where('qcm_course.department_id', $departmentId);
                            });
                        }
                    });
            })
            ->selectRaw(
                'legacy_q.id as question_id, ' .
                'CASE WHEN ' . $legacyCourseInDepartment . ' THEN legacy_q.course_id ELSE NULL END as course_id, ' .
                'CASE WHEN ' . $legacyCourseInDepartment . ' THEN legacy_q.chapter_id ELSE NULL END as chapter_id, ' .
                'CASE WHEN ' . $legacyCourseInDepartment . ' THEN legacy_q.topic_id ELSE NULL END as topic_id, ' .
                'CASE WHEN ' . $legacyCourseInDepartment . ' THEN legacy_q.sub_topic_id ELSE NULL END as sub_topic_id'
            );

        return $mappingLocations->union($legacyLocations);
    }

    /**
     * Questions actually eligible for student practice. This is the shared
     * denominator used by both the question-bank summary and coverage insight.
     */
    public function eligibleForPractice(int $departmentId): Builder
    {
        // The department question bank includes every non-deleted question.
        // Approval is not a membership/counting rule.
        $query = $this->forDepartment($departmentId);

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
     * Curriculum field attribution for every approved mapping in the department.
     *
     * @param string $column course_id|chapter_id|topic_id|sub_topic_id
     */
    public function curriculumColumnExpression(string $column): string
    {
        $allowed = ['course_id', 'chapter_id', 'topic_id', 'sub_topic_id'];
        if (! in_array($column, $allowed, true)) {
            throw new \InvalidArgumentException('Unsupported curriculum column.');
        }

        return Schema::hasTable('question_curriculum_mappings')
            ? 'department_mapping.' . $column
            : 'q.' . $column;
    }

    /**
     * Course attribution for the department question-bank summary. Every
     * approved curriculum location in the department is retained; legacy
     * questions fall back to q.course_id.
     */
    public function courseIdExpression(): string
    {
        return Schema::hasTable('question_curriculum_mappings')
            ? 'department_mapping.course_id'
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
