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

            // Build the nested curriculum tree from the same department-scoped
            // question query used by the summary counts. Each question is counted
            // once at each level, regardless of whether it has a subtopic.
            $courseHierarchyRows = collect();
            if (
                Schema::hasTable('chapters')
                && Schema::hasTable('topics')
                && Schema::hasTable('sub_topics')
                && Schema::hasColumn('questions', 'chapter_id')
                && Schema::hasColumn('questions', 'topic_id')
                && Schema::hasColumn('questions', 'sub_topic_id')
            ) {
                $courseHierarchyRows = (clone $questions)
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
                        $courseIdExpression . ' as course_id, ' .
                        'ch.id as chapter_id, ch.name as chapter_name, ' .
                        'ht.id as topic_id, ht.topic_name as topic_name, ' .
                        'st.id as sub_topic_id, COALESCE(NULLIF(st.title, \'\'), st.name) as sub_topic_name, ' .
                        'COUNT(DISTINCT q.id) as total'
                    )
                    ->groupBy(
                        DB::raw($courseIdExpression),
                        'ch.id',
                        'ch.name',
                        'ht.id',
                        'ht.topic_name',
                        'st.id',
                        'st.title',
                        'st.name'
                    )
                    ->get();
            }

            $hierarchyByCourse = $courseHierarchyRows
                ->groupBy(fn ($row) => $row->course_id === null ? 'null' : (string) $row->course_id)
                ->map(function ($courseRows) {
                    return $courseRows
                        ->groupBy(fn ($row) => $row->chapter_id === null ? 'null' : (string) $row->chapter_id)
                        ->map(function ($chapterRows) {
                            $chapter = $chapterRows->first();
                            $topics = $chapterRows
                                ->filter(fn ($row) => $row->topic_id !== null)
                                ->groupBy(fn ($row) => (string) $row->topic_id)
                                ->map(function ($topicRows) {
                                    $topic = $topicRows->first();
                                    $subTopics = $topicRows
                                        ->filter(fn ($row) => $row->sub_topic_id !== null)
                                        ->groupBy(fn ($row) => (string) $row->sub_topic_id)
                                        ->map(function ($subTopicRows) {
                                            $subTopic = $subTopicRows->first();
                                            return [
                                                'id' => (int) $subTopic->sub_topic_id,
                                                'name' => trim((string) $subTopic->sub_topic_name) !== ''
                                                    ? (string) $subTopic->sub_topic_name
                                                    : 'Untitled subtopic',
                                                'count' => (int) $subTopicRows->sum('total'),
                                            ];
                                        })
                                        ->values();

                                    return [
                                        'id' => (int) $topic->topic_id,
                                        'name' => trim((string) $topic->topic_name) !== ''
                                            ? (string) $topic->topic_name
                                            : 'Untitled topic',
                                        'count' => (int) $topicRows->sum('total'),
                                        'subtopics' => $subTopics,
                                    ];
                                })
                                ->values();

                            return [
                                'id' => $chapter->chapter_id === null ? null : (int) $chapter->chapter_id,
                                'name' => trim((string) $chapter->chapter_name) !== ''
                                    ? (string) $chapter->chapter_name
                                    : 'Unassigned chapter',
                                'count' => (int) $chapterRows->sum('total'),
                                'topics' => $topics,
                            ];
                        })
                        ->values();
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
