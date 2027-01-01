<?php

namespace App\Services;

use App\Models\User;
use App\Services\StudentMasteryInsightService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Coverage = distinct questions attempted / distinct eligible published questions
 * in the authenticated student's department and optional curriculum scope.
 *
 * The numerator is intersected with the same question-id set as the denominator.
 * This prevents global answers, secondary curriculum mappings, and legacy rows
 * from making the two sides of the ratio describe different question banks.
 */
class StudentCoverageInsightService
{
    protected StudentMasteryInsightService $mastery;

    public function __construct(StudentMasteryInsightService $mastery)
    {
        $this->mastery = $mastery;
    }

    /**
     * Return the distinct eligible question IDs for one department and optional
     * curriculum location. Question rows are counted once even when they have
     * multiple approved curriculum mappings.
     *
     * @return Collection<int, int>
     */
    public function eligiblePublishedQuestionIds(
        int $departmentId,
        ?int $courseId = null,
        ?int $chapterId = null,
        ?int $topicId = null,
        ?int $subtopicId = null
    ): Collection {
        $query = DB::table('questions as q')
            ->where('q.approved', true);

        // Question does not use Eloquent SoftDeletes, so this must be explicit.
        if (Schema::hasColumn('questions', 'deleted_at')) {
            $query->whereNull('q.deleted_at');
        }

        if (Schema::hasColumn('questions', 'question_type')) {
            $query->where(function ($q) {
                $q->whereNull('q.question_type')
                    ->orWhereNotIn('q.question_type', ['image', 'view_only', 'view-only']);
            });
        }

        if (Schema::hasColumn('questions', 'visualization_type')) {
            $query->where(function ($q) {
                $q->whereNull('q.visualization_type')
                    ->orWhereNotIn('q.visualization_type', ['view_only', 'view-only']);
            });
        }

        // A student's question bank is department-scoped. A course may be
        // shared by departments, and questions may also belong through an
        // approved secondary mapping or a department exam.
        $query->where(function ($scope) use ($departmentId) {
            $hasDepartmentSource = false;

            if (Schema::hasTable('course_department')) {
                $scope->whereIn('q.course_id', function ($sub) use ($departmentId) {
                    $sub->select('course_id')
                        ->from('course_department')
                        ->where('department_id', $departmentId);
                });
                $hasDepartmentSource = true;
            }

            if (Schema::hasTable('question_curriculum_mappings')) {
                $scope->orWhereIn('q.id', function ($sub) use ($departmentId) {
                    $sub->select('m.question_id')
                        ->from('question_curriculum_mappings as m')
                        ->where('m.status', 'approved')
                        ->where(function ($mappingScope) use ($departmentId) {
                            $mappingScope->where('m.department_id', $departmentId);
                            if (Schema::hasTable('course_department')) {
                                $mappingScope->orWhereIn('m.course_id', function ($courses) use ($departmentId) {
                                    $courses->select('course_id')
                                        ->from('course_department')
                                        ->where('department_id', $departmentId);
                                });
                            }
                        });
                    if (Schema::hasColumn('question_curriculum_mappings', 'deleted_at')) {
                        $sub->whereNull('m.deleted_at');
                    }
                });
                $hasDepartmentSource = true;
            }

            if (Schema::hasTable('exam_questions') && Schema::hasTable('exams')) {
                $scope->orWhereIn('q.id', function ($sub) use ($departmentId) {
                    $sub->select('eq.question_id')
                        ->from('exam_questions as eq')
                        ->join('exams as e', 'e.id', '=', 'eq.exam_id')
                        ->where('e.department_id', $departmentId);
                    if (Schema::hasColumn('exams', 'deleted_at')) {
                        $sub->whereNull('e.deleted_at');
                    }
                });
                $hasDepartmentSource = true;
            }

            // Never fall back to the entire bank if department relationships
            // are unavailable. An empty result is safer than cross-department data.
            if (! $hasDepartmentSource) {
                $scope->whereRaw('1 = 0');
            }
        });

        $this->applyCurriculumFilter($query, 'course_id', $courseId);
        $this->applyCurriculumFilter($query, 'chapter_id', $chapterId);
        $this->applyCurriculumFilter($query, 'topic_id', $topicId);
        $this->applyCurriculumFilter($query, 'sub_topic_id', $subtopicId);

        return $query->distinct()
            ->orderBy('q.id')
            ->pluck('q.id')
            ->map(fn ($id) => (int) $id)
            ->values();
    }

    private function applyCurriculumFilter($query, string $column, ?int $value): void
    {
        if ($value === null) {
            return;
        }

        $query->where(function ($scope) use ($column, $value) {
            $hasSource = false;

            if (Schema::hasColumn('questions', $column)) {
                $scope->where('q.' . $column, $value);
                $hasSource = true;
            }

            if (
                Schema::hasTable('question_curriculum_mappings')
                && Schema::hasColumn('question_curriculum_mappings', $column)
            ) {
                $scope->orWhereIn('q.id', function ($sub) use ($column, $value) {
                    $sub->select('question_id')
                        ->from('question_curriculum_mappings')
                        ->where($column, $value)
                        ->where('status', 'approved');
                    if (Schema::hasColumn('question_curriculum_mappings', 'deleted_at')) {
                        $sub->whereNull('deleted_at');
                    }
                });
                $hasSource = true;
            }

            if (! $hasSource) {
                $scope->whereRaw('1 = 0');
            }
        });
    }

    public function publishedQuestionCount(
        int $departmentId,
        ?int $courseId = null,
        ?int $chapterId = null,
        ?int $topicId = null,
        ?int $subtopicId = null
    ): int {
        return $this->eligiblePublishedQuestionIds(
            $departmentId,
            $courseId,
            $chapterId,
            $topicId,
            $subtopicId
        )->count();
    }

    /**
     * @return array{attempted:int,available:int,coverage:float|null,department_id:int|null,scope:string,reason:?string}
     */
    public function coverageForStudent(
        int $studentId,
        ?int $courseId = null,
        ?int $chapterId = null,
        ?int $topicId = null,
        ?int $subtopicId = null
    ): array {
        $departmentId = User::query()->whereKey($studentId)->value('department_id');

        if (! $departmentId) {
            return [
                'attempted' => 0,
                'available' => 0,
                'coverage' => null,
                'department_id' => null,
                'scope' => 'department',
                'reason' => 'Assign a department to your profile to calculate question-bank coverage.',
            ];
        }

        $eligibleIds = $this->eligiblePublishedQuestionIds(
            (int) $departmentId,
            $courseId,
            $chapterId,
            $topicId,
            $subtopicId
        );
        $available = $eligibleIds->count();

        // Use exactly the same eligible question IDs for the numerator. The
        // latest-answer collection is already distinct by question_id.
        $eligibleLookup = array_fill_keys($eligibleIds->all(), true);
        $latest = $this->mastery->latestAnswersForStudent($studentId);
        $attempted = $latest->filter(
            fn ($answer) => isset($eligibleLookup[(int) ($answer['question_id'] ?? 0)])
        )->count();

        if ($available <= 0) {
            return [
                'attempted' => 0,
                'available' => 0,
                'coverage' => null,
                'department_id' => (int) $departmentId,
                'scope' => 'department',
                'reason' => 'No eligible published questions were found for your department and selected curriculum scope.',
            ];
        }

        return [
            'attempted' => $attempted,
            'available' => $available,
            'coverage' => round(($attempted / $available) * 100, 2),
            'department_id' => (int) $departmentId,
            'scope' => 'department',
            'reason' => null,
        ];
    }

    /**
     * Course inventory warnings: courses with fewer than the target number of
     * eligible published questions. Returns per-course counts.
     *
     * @return array<int, array{course_id:int,published:int,target:int,missing:int,affected_topics:array,awaiting_approval:int}>
     */
    public function courseInventory(?int $courseId = null, ?int $departmentId = null): array
    {
        $target = (int) config('insights.thresholds.course_inventory_target', 10);
        $hasMappings = Schema::hasTable('question_curriculum_mappings');
        $mappingHasDeletedAt = $hasMappings && Schema::hasColumn('question_curriculum_mappings', 'deleted_at');
        $questionHasDeletedAt = Schema::hasColumn('questions', 'deleted_at');
        $questionHasType = Schema::hasColumn('questions', 'question_type');
        $questionHasVisualization = Schema::hasColumn('questions', 'visualization_type');
        $courseHasDeletedAt = Schema::hasColumn('courses', 'deleted_at');

        $courses = \App\Models\Course::query();
        if ($courseId !== null) {
            $courses->where('id', $courseId);
        }
        if ($departmentId !== null) {
            $courses->whereHas('departments', fn ($q) => $q->where('departments.id', $departmentId));
        }
        if ($courseHasDeletedAt) {
            $courses->whereNull('deleted_at');
        }

        $out = [];
        foreach ($courses->get() as $course) {
            $courseQuestionScope = function ($query) use ($course, $hasMappings, $mappingHasDeletedAt) {
                $query->where('q.course_id', $course->id);
                if ($hasMappings) {
                    $query->orWhereIn('q.id', function ($sub) use ($course, $mappingHasDeletedAt) {
                        $sub->select('question_id')
                            ->from('question_curriculum_mappings')
                            ->where('course_id', $course->id)
                            ->where('status', 'approved');
                        if ($mappingHasDeletedAt) {
                            $sub->whereNull('deleted_at');
                        }
                    });
                }
            };

            $publishedQuery = DB::table('questions as q')
                ->where('q.approved', true)
                ->where($courseQuestionScope);
            if ($questionHasDeletedAt) {
                $publishedQuery->whereNull('q.deleted_at');
            }
            if ($questionHasType) {
                $publishedQuery->where(function ($q) {
                    $q->whereNull('q.question_type')->orWhereNotIn('q.question_type', ['image', 'view_only', 'view-only']);
                });
            }
            if ($questionHasVisualization) {
                $publishedQuery->where(function ($q) {
                    $q->whereNull('q.visualization_type')->orWhereNotIn('q.visualization_type', ['view_only', 'view-only']);
                });
            }
            $published = (int) (clone $publishedQuery)->distinct()->count('q.id');

            $awaitingQuery = DB::table('questions as q')
                ->where('q.approved', false)
                ->where($courseQuestionScope);
            if ($questionHasDeletedAt) {
                $awaitingQuery->whereNull('q.deleted_at');
            }
            $awaiting = (int) (clone $awaitingQuery)->distinct()->count('q.id');

            $chapterIds = \App\Models\Chapter::query()->where('course_id', $course->id)->pluck('id');
            $topicIds = \App\Models\Topic::query()->whereIn('chapter_id', $chapterIds)->pluck('id');
            if ($hasMappings) {
                $mappedTopicIds = DB::table('question_curriculum_mappings')
                    ->where('course_id', $course->id)
                    ->where('status', 'approved')
                    ->whereNotNull('topic_id')
                    ->when($mappingHasDeletedAt, fn ($q) => $q->whereNull('deleted_at'))
                    ->pluck('topic_id');
                $topicIds = $topicIds->merge($mappedTopicIds)->unique()->values();
            }

            $affected = [];
            foreach ($topicIds as $topicId) {
                $topicQuestionScope = function ($query) use ($course, $topicId, $hasMappings, $mappingHasDeletedAt) {
                    $query->where('q.course_id', $course->id)->where('q.topic_id', $topicId);
                    if ($hasMappings) {
                        $query->orWhereIn('q.id', function ($sub) use ($course, $topicId, $mappingHasDeletedAt) {
                            $sub->select('question_id')
                                ->from('question_curriculum_mappings')
                                ->where('course_id', $course->id)
                                ->where('topic_id', $topicId)
                                ->where('status', 'approved');
                            if ($mappingHasDeletedAt) {
                                $sub->whereNull('deleted_at');
                            }
                        });
                    }
                };
                $topicQuery = DB::table('questions as q')
                    ->where('q.approved', true)
                    ->where($topicQuestionScope);
                if ($questionHasDeletedAt) {
                    $topicQuery->whereNull('q.deleted_at');
                }
                if ($questionHasType) {
                    $topicQuery->where(function ($q) {
                        $q->whereNull('q.question_type')->orWhereNotIn('q.question_type', ['image', 'view_only', 'view-only']);
                    });
                }
                if ($questionHasVisualization) {
                    $topicQuery->where(function ($q) {
                        $q->whereNull('q.visualization_type')->orWhereNotIn('q.visualization_type', ['view_only', 'view-only']);
                    });
                }
                if ((int) (clone $topicQuery)->distinct()->count('q.id') === 0) {
                    $affected[] = (int) $topicId;
                }
            }

            if ($published < $target) {
                $out[] = [
                    'course_id' => (int) $course->id,
                    'published' => $published,
                    'target' => $target,
                    'missing' => max(0, $target - $published),
                    'affected_topics' => $affected,
                    'awaiting_approval' => $awaiting,
                ];
            }
        }

        return $out;
    }

}
