<?php

namespace App\Http\Controllers\Api\V1\Student;

use App\Http\Controllers\Api\V1\BaseController;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class StudentQuestionBankController extends BaseController
{
    /**
     * GET /api/v1/student/performance/question-bank
     *
     * Counts non-deleted questions associated with the authenticated
     * student's department. The department is never accepted from input.
     */
    public function index(): JsonResponse
    {
        $user = Auth::user();
        if (!$user) {
            return $this->unauthorizedResponse();
        }

        $departmentId = (int) ($user->department_id ?? 0);
        if ($departmentId <= 0) {
            return $this->successResponse([
                'department' => null,
                'total' => 0,
                'by_course' => [],
                'by_difficulty' => [],
                'by_bloom_level' => [],
                'by_topic' => [],
                'has_department' => false,
            ]);
        }

        try {
            $hasMappings = Schema::hasTable('question_curriculum_mappings');

            $mappingCourses = $hasMappings
                ? DB::table('question_curriculum_mappings')
                    ->selectRaw("question_id, COALESCE(MIN(CASE WHEN role = 'primary' THEN course_id END), MIN(course_id)) as course_id")
                    ->where('department_id', $departmentId)
                    ->where('status', 'approved')
                    ->groupBy('question_id')
                : null;

            $questions = DB::table('questions as q')
                ->whereNull('q.deleted_at');

            if ($hasMappings) {
                $questions->leftJoinSub($mappingCourses, 'department_mapping', function ($join) {
                    $join->on('department_mapping.question_id', '=', 'q.id');
                });
                $questions->where(function ($scope) use ($departmentId) {
                    $scope->whereExists(function ($query) use ($departmentId) {
                        $query->selectRaw('1')
                            ->from('question_curriculum_mappings as qcm')
                            ->whereColumn('qcm.question_id', 'q.id')
                            ->where('qcm.status', 'approved')
                            ->where(function ($departmentScope) use ($departmentId) {
                                $departmentScope->where('qcm.department_id', $departmentId);
                                if (Schema::hasTable('course_department')) {
                                    $departmentScope->orWhereExists(function ($pivot) use ($departmentId) {
                                        $pivot->selectRaw('1')
                                            ->from('course_department as qcm_cd')
                                            ->whereColumn('qcm_cd.course_id', DB::raw('COALESCE(qcm.course_id, q.course_id)'))
                                            ->where('qcm_cd.department_id', $departmentId);
                                    });
                                }
                                if (Schema::hasColumn('courses', 'department_id')) {
                                    $departmentScope->orWhereExists(function ($course) use ($departmentId) {
                                        $course->selectRaw('1')
                                            ->from('courses as qcm_course')
                                            ->whereColumn('qcm_course.id', DB::raw('COALESCE(qcm.course_id, q.course_id)'))
                                            ->where('qcm_course.department_id', $departmentId);
                                    });
                                }
                            });
                    })->orWhere(function ($legacy) use ($departmentId) {
                        $legacy->whereNotExists(function ($query) {
                            $query->selectRaw('1')
                                ->from('question_curriculum_mappings as qcm_any')
                                ->whereColumn('qcm_any.question_id', 'q.id');
                        });
                        $this->applyLegacyDepartmentScope($legacy, $departmentId);
                    });
                });
                $courseIdExpression = 'COALESCE(department_mapping.course_id, q.course_id)';
            } else {
                $this->applyLegacyDepartmentScope($questions, $departmentId);
                $courseIdExpression = 'q.course_id';
            }

            $total = (int) (clone $questions)->distinct('q.id')->count('q.id');

            $courseRows = (clone $questions)
                ->leftJoin('courses as c', function ($join) use ($courseIdExpression) {
                    $join->on('c.id', '=', DB::raw($courseIdExpression))
                        ->when(Schema::hasColumn('courses', 'deleted_at'), function ($query) {
                            $query->whereNull('c.deleted_at');
                        })
                        ->when(Schema::hasColumn('courses', 'is_active'), function ($query) {
                            $query->where('c.is_active', 1);
                        });
                })
                ->selectRaw($courseIdExpression . ' as course_id, COALESCE(c.name, \'Unassigned\') as name, COUNT(DISTINCT q.id) as total')
                ->groupBy(DB::raw($courseIdExpression), 'c.name')
                ->orderBy('name')
                ->get();

            // Group by the underlying columns, then normalize labels in PHP.
            // MySQL ONLY_FULL_GROUP_BY can reject SELECT expressions that wrap
            // grouped columns (for example TRIM/COALESCE), even when the same
            // expression appears in GROUP BY.
            $difficultyRows = (clone $questions)
                ->selectRaw("q.difficulty as raw_name, COUNT(DISTINCT q.id) as total")
                ->groupBy('q.difficulty')
                ->get()
                ->groupBy(function ($row) {
                    $name = trim((string) $row->raw_name);
                    return $name !== '' ? $name : 'Unassigned';
                })
                ->map(fn ($rows, $name) => (object) [
                    'name' => $name,
                    'total' => (int) $rows->sum('total'),
                ])
                ->sortBy('name')
                ->values();

            $bloomRows = (clone $questions)
                ->selectRaw("q.bloom_level as raw_name, COUNT(DISTINCT q.id) as total")
                ->groupBy('q.bloom_level')
                ->get()
                ->groupBy(function ($row) {
                    $name = trim((string) $row->raw_name);
                    return $name !== '' ? $name : 'Unassigned';
                })
                ->map(fn ($rows, $name) => (object) [
                    'name' => $name,
                    'total' => (int) $rows->sum('total'),
                ])
                ->sortBy('name')
                ->values();

            $topicRows = Schema::hasTable('topics') && Schema::hasColumn('questions', 'topic_id')
                ? (clone $questions)
                    ->leftJoin('topics as t', function ($join) {
                        $join->on('t.id', '=', 'q.topic_id')
                            ->whereNull('t.deleted_at');
                    })
                    ->selectRaw("q.topic_id as topic_id, t.topic_name as raw_name, COUNT(DISTINCT q.id) as total")
                    ->groupBy('q.topic_id', 't.topic_name')
                    ->get()
                    ->groupBy(function ($row) {
                        $name = trim((string) $row->raw_name);
                        return $name !== '' ? $name : 'Unassigned';
                    })
                    ->map(fn ($rows, $name) => (object) [
                        'name' => $name,
                        'total' => (int) $rows->sum('total'),
                    ])
                    ->sortBy('name')
                    ->values()
                : collect([(object) ['name' => 'Unassigned', 'total' => $total]]);

            $courseDifficultyRows = (clone $questions)
                ->selectRaw($courseIdExpression . ' as course_id, q.difficulty as raw_name, COUNT(DISTINCT q.id) as total')
                ->groupBy(DB::raw($courseIdExpression), 'q.difficulty')
                ->get()
                ->groupBy(function ($row) {
                    $name = trim((string) $row->raw_name);
                    $courseId = $row->course_id === null ? 'null' : (string) $row->course_id;
                    return $courseId . '|' . ($name !== '' ? $name : 'Unassigned');
                })
                ->map(function ($rows) {
                    $first = $rows->first();
                    $name = trim((string) $first->raw_name);
                    return (object) [
                        'course_id' => $first->course_id,
                        'name' => $name !== '' ? $name : 'Unassigned',
                        'total' => (int) $rows->sum('total'),
                    ];
                })
                ->values();

            $courseBloomRows = (clone $questions)
                ->selectRaw($courseIdExpression . ' as course_id, q.bloom_level as raw_name, COUNT(DISTINCT q.id) as total')
                ->groupBy(DB::raw($courseIdExpression), 'q.bloom_level')
                ->get()
                ->groupBy(function ($row) {
                    $name = trim((string) $row->raw_name);
                    $courseId = $row->course_id === null ? 'null' : (string) $row->course_id;
                    return $courseId . '|' . ($name !== '' ? $name : 'Unassigned');
                })
                ->map(function ($rows) {
                    $first = $rows->first();
                    $name = trim((string) $first->raw_name);
                    return (object) [
                        'course_id' => $first->course_id,
                        'name' => $name !== '' ? $name : 'Unassigned',
                        'total' => (int) $rows->sum('total'),
                    ];
                })
                ->values();

            $byCourse = $courseRows->map(function ($course) use ($courseDifficultyRows, $courseBloomRows) {
                $courseId = $course->course_id === null ? null : (int) $course->course_id;
                $difficulty = $courseDifficultyRows
                    ->filter(fn ($row) => ($row->course_id === null ? null : (int) $row->course_id) === $courseId)
                    ->map(fn ($row) => ['name' => (string) $row->name, 'count' => (int) $row->total])
                    ->values();
                $bloom = $courseBloomRows
                    ->filter(fn ($row) => ($row->course_id === null ? null : (int) $row->course_id) === $courseId)
                    ->map(fn ($row) => ['name' => (string) $row->name, 'count' => (int) $row->total])
                    ->values();

                return [
                    'id' => $courseId,
                    'name' => (string) $course->name,
                    'total' => (int) $course->total,
                    'by_difficulty' => $difficulty,
                    'by_bloom_level' => $bloom,
                ];
            })->values();

            $department = DB::table('departments')
                ->where('id', $departmentId)
                ->whereNull('deleted_at')
                ->first(['id', 'name']);

            return $this->successResponse([
                'department' => $department ? ['id' => (int) $department->id, 'name' => $department->name] : null,
                'total' => $total,
                'by_course' => $byCourse,
                'by_difficulty' => $difficultyRows->map(fn ($row) => ['name' => (string) $row->name, 'count' => (int) $row->total])->values(),
                'by_bloom_level' => $bloomRows->map(fn ($row) => ['name' => (string) $row->name, 'count' => (int) $row->total])->values(),
                'by_topic' => $topicRows->map(fn ($row) => ['name' => (string) $row->name, 'count' => (int) $row->total])->values(),
                'has_department' => $department !== null,
            ]);
        } catch (\Throwable $exception) {
            return $this->serverErrorResponse('Failed to load department question counts.', $exception);
        }
    }

    /**
     * Legacy questions without curriculum mapping rows are scoped by their
     * primary course's department or by an exam assigned to the department.
     */
    private function applyLegacyDepartmentScope($query, int $departmentId): void
    {
        $query->where(function ($scope) use ($departmentId) {
            $scope->whereExists(function ($pivot) use ($departmentId) {
                $pivot->selectRaw('1')
                    ->from('course_department as cd')
                    ->whereColumn('cd.course_id', 'q.course_id')
                    ->where('cd.department_id', $departmentId);
            })->orWhereExists(function ($exam) use ($departmentId) {
                $exam->selectRaw('1')
                    ->from('exam_questions as eq')
                    ->join('exams as e', 'e.id', '=', 'eq.exam_id')
                    ->whereColumn('eq.question_id', 'q.id')
                    ->where('e.department_id', $departmentId)
                    ->where('e.is_active', 1)
                    ->whereNull('e.deleted_at');
            });
        });
    }
}
