<?php

namespace App\Http\Controllers\Api\V1\Student;

use App\Http\Controllers\Api\V1\BaseController;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Services\StudentDepartmentQuestionBankScope;
use Illuminate\Support\Facades\Schema;

class StudentQuestionBankController extends BaseController
{
    public function __construct(private readonly StudentDepartmentQuestionBankScope $departmentScope)
    {
    }

    /**
     * GET /api/v1/student/performance/question-bank
     *
     * Counts eligible published questions available to the authenticated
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
            // Share the exact department-membership rules with practice coverage.
            $questions = $this->departmentScope->eligibleForPractice($departmentId);
            $courseIdExpression = $this->departmentScope->curriculumColumnExpression('course_id');
            $chapterIdExpression = $this->departmentScope->curriculumColumnExpression('chapter_id');
            $topicIdExpression = $this->departmentScope->curriculumColumnExpression('topic_id');
            $subTopicIdExpression = $this->departmentScope->curriculumColumnExpression('sub_topic_id');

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

            // Include every active course assigned to this department, even
            // when its current eligible question count is zero. Question rows
            // remain the source of the counts; the department course catalogue
            // supplies the complete list of courses to display.
            $departmentCourseIds = collect();
            if (Schema::hasTable('course_department')) {
                $departmentCourseIds = $departmentCourseIds->merge(
                    DB::table('course_department')
                        ->where('department_id', $departmentId)
                        ->pluck('course_id')
                );
            }
            if (Schema::hasColumn('courses', 'department_id')) {
                $departmentCourseIds = $departmentCourseIds->merge(
                    DB::table('courses')
                        ->where('department_id', $departmentId)
                        ->pluck('id')
                );
            }
            if (Schema::hasTable('question_curriculum_mappings')) {
                $departmentCourseIds = $departmentCourseIds->merge(
                    DB::table('question_curriculum_mappings')
                        ->where('department_id', $departmentId)
                        ->where('status', 'approved')
                        ->when(Schema::hasColumn('question_curriculum_mappings', 'deleted_at'), function ($query) {
                            $query->whereNull('deleted_at');
                        })
                        ->whereNotNull('course_id')
                        ->pluck('course_id')
                );
            }

            $departmentCourseIds = $departmentCourseIds
                ->map(fn ($id) => (int) $id)
                ->filter(fn ($id) => $id > 0)
                ->unique()
                ->values();

            if ($departmentCourseIds->isNotEmpty()) {
                $courseCatalog = DB::table('courses as c')
                    ->whereIn('c.id', $departmentCourseIds)
                    ->when(Schema::hasColumn('courses', 'deleted_at'), fn ($query) => $query->whereNull('c.deleted_at'))
                    ->when(Schema::hasColumn('courses', 'is_active'), fn ($query) => $query->where('c.is_active', 1))
                    ->orderBy('c.name')
                    ->get(['c.id', 'c.name']);

                $questionCountsByCourse = $courseRows->keyBy(
                    fn ($row) => $row->course_id === null ? 'null' : (string) $row->course_id
                );

                $catalogRows = $courseCatalog->map(function ($course) use ($questionCountsByCourse) {
                    $existing = $questionCountsByCourse->get((string) $course->id);
                    return (object) [
                        'course_id' => (int) $course->id,
                        'name' => (string) $course->name,
                        'total' => $existing ? (int) $existing->total : 0,
                    ];
                });

                $catalogIds = $courseCatalog->pluck('id')->map(fn ($id) => (string) $id)->all();
                $unlistedQuestionRows = $courseRows->filter(function ($row) use ($catalogIds) {
                    return $row->course_id === null || ! in_array((string) $row->course_id, $catalogIds, true);
                });

                $courseRows = $catalogRows
                    ->concat($unlistedQuestionRows)
                    ->sortBy('name')
                    ->values();
            }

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
                    ->leftJoin('topics as t', function ($join) use ($topicIdExpression) {
                        $join->on('t.id', '=', DB::raw($topicIdExpression))
                            ->whereNull('t.deleted_at');
                    })
                    ->selectRaw($topicIdExpression . " as topic_id, t.topic_name as raw_name, COUNT(DISTINCT q.id) as total")
                    ->groupBy(DB::raw($topicIdExpression), 't.topic_name')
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

            // Build independent distinct aggregates at each hierarchy level.
            // Summing topic/subtopic counts can double-count a question mapped
            // to more than one child location in the same chapter.
            $chapterRows = collect();
            $hierarchyTopicRows = collect();
            $subTopicRows = collect();

            if (
                Schema::hasTable('chapters')
                && Schema::hasTable('topics')
                && Schema::hasTable('sub_topics')
                && Schema::hasColumn('questions', 'chapter_id')
                && Schema::hasColumn('questions', 'topic_id')
                && Schema::hasColumn('questions', 'sub_topic_id')
            ) {
                $chapterRows = (clone $questions)
                    ->leftJoin('sub_topics as st', function ($join) use ($subTopicIdExpression) {
                        $join->on('st.id', '=', DB::raw($subTopicIdExpression))
                            ->whereNull('st.deleted_at');
                    })
                    ->leftJoin('topics as ht', function ($join) use ($topicIdExpression) {
                        $join->on('ht.id', '=', DB::raw('COALESCE(' . $topicIdExpression . ', st.topic_id)'))
                            ->whereNull('ht.deleted_at');
                    })
                    ->leftJoin('chapters as ch', function ($join) use ($chapterIdExpression) {
                        $join->on('ch.id', '=', DB::raw('COALESCE(' . $chapterIdExpression . ', ht.chapter_id)'))
                            ->whereNull('ch.deleted_at');
                    })
                    ->selectRaw(
                        $courseIdExpression . ' as course_id, ch.id as chapter_id, ' .
                        'ch.name as chapter_name, COUNT(DISTINCT q.id) as total'
                    )
                    ->groupBy(DB::raw($courseIdExpression), 'ch.id', 'ch.name')
                    ->get();

                $hierarchyTopicRows = (clone $questions)
                    ->leftJoin('sub_topics as st', function ($join) use ($subTopicIdExpression) {
                        $join->on('st.id', '=', DB::raw($subTopicIdExpression))
                            ->whereNull('st.deleted_at');
                    })
                    ->leftJoin('topics as ht', function ($join) use ($topicIdExpression) {
                        $join->on('ht.id', '=', DB::raw('COALESCE(' . $topicIdExpression . ', st.topic_id)'))
                            ->whereNull('ht.deleted_at');
                    })
                    ->leftJoin('chapters as ch', function ($join) use ($chapterIdExpression) {
                        $join->on('ch.id', '=', DB::raw('COALESCE(' . $chapterIdExpression . ', ht.chapter_id)'))
                            ->whereNull('ch.deleted_at');
                    })
                    ->selectRaw(
                        $courseIdExpression . ' as course_id, ch.id as chapter_id, ' .
                        'ht.id as topic_id, ht.topic_name as topic_name, COUNT(DISTINCT q.id) as total'
                    )
                    ->groupBy(
                        DB::raw($courseIdExpression),
                        'ch.id',
                        'ht.id',
                        'ht.topic_name'
                    )
                    ->get();

                if (Schema::hasTable('sub_topics') && Schema::hasColumn('questions', 'sub_topic_id')) {
                    $subTopicRows = (clone $questions)
                        ->leftJoin('sub_topics as st', function ($join) use ($subTopicIdExpression) {
                            $join->on('st.id', '=', DB::raw($subTopicIdExpression))
                                ->whereNull('st.deleted_at');
                        })
                        ->leftJoin('topics as ht', function ($join) use ($topicIdExpression) {
                            $join->on('ht.id', '=', DB::raw('COALESCE(' . $topicIdExpression . ', st.topic_id)'))
                                ->whereNull('ht.deleted_at');
                        })
                        ->leftJoin('chapters as ch', function ($join) use ($chapterIdExpression) {
                            $join->on('ch.id', '=', DB::raw('COALESCE(' . $chapterIdExpression . ', ht.chapter_id)'))
                                ->whereNull('ch.deleted_at');
                        })
                        ->selectRaw(
                            $courseIdExpression . ' as course_id, ch.id as chapter_id, ' .
                            'ht.id as topic_id, st.id as sub_topic_id, ' .
                            'COALESCE(NULLIF(st.title, \'\'), st.name) as sub_topic_name, ' .
                            'COUNT(DISTINCT q.id) as total'
                        )
                        ->groupBy(
                            DB::raw($courseIdExpression),
                            'ch.id',
                            'ht.id',
                            'st.id',
                            'st.title',
                            'st.name'
                        )
                        ->get();
                }
            }

            $hierarchyByCourse = $chapterRows
                ->groupBy(fn ($row) => $row->course_id === null ? 'null' : (string) $row->course_id)
                ->map(function ($courseChapters, $courseKey) use ($hierarchyTopicRows, $subTopicRows) {
                    return $courseChapters->map(function ($chapter) use ($courseKey, $hierarchyTopicRows, $subTopicRows) {
                        $chapterKey = $chapter->chapter_id === null ? 'null' : (string) $chapter->chapter_id;
                        $topics = $hierarchyTopicRows
                            ->filter(fn ($row) =>
                                ($row->course_id === null ? 'null' : (string) $row->course_id) === $courseKey
                                && ($row->chapter_id === null ? 'null' : (string) $row->chapter_id) === $chapterKey
                                && $row->topic_id !== null
                            )
                            ->map(function ($topic) use ($courseKey, $chapterKey, $subTopicRows) {
                                $topicKey = (string) $topic->topic_id;
                                $subtopics = $subTopicRows
                                    ->filter(fn ($row) =>
                                        ($row->course_id === null ? 'null' : (string) $row->course_id) === $courseKey
                                        && ($row->chapter_id === null ? 'null' : (string) $row->chapter_id) === $chapterKey
                                        && (string) $row->topic_id === $topicKey
                                        && $row->sub_topic_id !== null
                                    )
                                    ->map(fn ($row) => [
                                        'id' => (int) $row->sub_topic_id,
                                        'name' => trim((string) $row->sub_topic_name) !== ''
                                            ? (string) $row->sub_topic_name
                                            : 'Untitled subtopic',
                                        'count' => (int) $row->total,
                                    ])
                                    ->values();

                                return [
                                    'id' => (int) $topic->topic_id,
                                    'name' => trim((string) $topic->topic_name) !== ''
                                        ? (string) $topic->topic_name
                                        : 'Untitled topic',
                                    'count' => (int) $topic->total,
                                    'subtopics' => $subtopics,
                                ];
                            })
                            ->values();

                        return [
                            'id' => $chapter->chapter_id === null ? null : (int) $chapter->chapter_id,
                            'name' => trim((string) $chapter->chapter_name) !== ''
                                ? (string) $chapter->chapter_name
                                : 'Unassigned chapter',
                            'count' => (int) $chapter->total,
                            'topics' => $topics,
                        ];
                    })->values();
                });

            $byCourse = $courseRows->map(function ($course) use ($courseDifficultyRows, $courseBloomRows, $hierarchyByCourse) {
                $courseId = $course->course_id === null ? null : (int) $course->course_id;
                $difficulty = $courseDifficultyRows
                    ->filter(fn ($row) => ($row->course_id === null ? null : (int) $row->course_id) === $courseId)
                    ->map(fn ($row) => ['name' => (string) $row->name, 'count' => (int) $row->total])
                    ->values();
                $bloom = $courseBloomRows
                    ->filter(fn ($row) => ($row->course_id === null ? null : (int) $row->course_id) === $courseId)
                    ->map(fn ($row) => ['name' => (string) $row->name, 'count' => (int) $row->total])
                    ->values();

                $courseKey = $courseId === null ? 'null' : (string) $courseId;
                $chapters = $hierarchyByCourse->get($courseKey, collect());

                return [
                    'id' => $courseId,
                    'name' => (string) $course->name,
                    'total' => (int) $course->total,
                    'chapters' => $chapters,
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


}
