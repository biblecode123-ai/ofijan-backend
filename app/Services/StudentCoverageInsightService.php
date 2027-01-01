<?php

namespace App\Services;

use App\Models\Question;
use App\Models\User;
use App\Services\StudentMasteryInsightService;
use Illuminate\Support\Facades\DB;

/**
 * Coverage = distinct questions attempted / eligible published questions
 * in the student's own department (or a narrower curriculum scope).
 */
class StudentCoverageInsightService
{
    protected StudentMasteryInsightService $mastery;

    public function __construct(StudentMasteryInsightService $mastery)
    {
        $this->mastery = $mastery;
    }

    /**
     * Resolve the department's canonical course set from course_department.
     * This is the same department/course relationship used by the curriculum.
     */
    private function departmentCourseIds(int $departmentId): array
    {
        return DB::table('course_department')
            ->where('department_id', $departmentId)
            ->pluck('course_id')
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();
    }

    public function publishedQuestionCount(
        ?int $courseId = null,
        ?int $chapterId = null,
        ?int $topicId = null,
        ?int $subtopicId = null,
        ?int $departmentId = null
    ): int {
        $q = Question::query()->where('approved', true)->whereNull('deleted_at');

        if ($departmentId !== null) {
            $courseIds = $this->departmentCourseIds($departmentId);
            if (empty($courseIds)) {
                return 0;
            }
            $q->whereIn('course_id', $courseIds);
        }
        if ($courseId !== null) $q->where('course_id', $courseId);
        if ($chapterId !== null) $q->where('chapter_id', $chapterId);
        if ($topicId !== null) $q->where('topic_id', $topicId);
        if ($subtopicId !== null) $q->where('sub_topic_id', $subtopicId);

        // Exclude view-only content using the same eligibility rules as answers.
        $q->where(function ($qq) {
            $qq->whereNull('question_type')
                ->orWhereNotIn('question_type', ['image', 'view_only', 'view-only']);
        });
        $q->where(function ($qq) {
            $qq->whereNull('visualization_type')
                ->orWhereNotIn('visualization_type', ['image', 'view_only', 'view-only']);
        });

        return (int) $q->distinct('questions.id')->count('questions.id');
    }

    /**
     * @return array{attempted:int,available:int,coverage:float|null,department_id:int|null,scope:string}
     */
    public function coverageForStudent(
        int $studentId,
        ?int $courseId = null,
        ?int $chapterId = null,
        ?int $topicId = null,
        ?int $subtopicId = null
    ): array {
        $student = User::query()->select(['id', 'department_id'])->find($studentId);
        $departmentId = $student && $student->department_id
            ? (int) $student->department_id
            : null;

        // Never silently fall back to a platform-wide denominator. Without a
        // department, the student's question-bank coverage is undefined.
        if ($departmentId === null) {
            return [
                'attempted' => 0,
                'available' => 0,
                'coverage' => null,
                'department_id' => null,
                'scope' => 'department_unavailable',
            ];
        }

        $courseIds = $this->departmentCourseIds($departmentId);
        if (empty($courseIds)) {
            return [
                'attempted' => 0,
                'available' => 0,
                'coverage' => null,
                'department_id' => $departmentId,
                'scope' => 'department_has_no_courses',
            ];
        }

        $latest = $this->mastery->latestAnswersForStudent($studentId);
        $filter = function ($r) use ($courseIds, $courseId, $chapterId, $topicId, $subtopicId) {
            if (!in_array((int) ($r['course_id'] ?? 0), $courseIds, true)) return false;
            if ($courseId !== null && (int) ($r['course_id'] ?? 0) !== $courseId) return false;
            if ($chapterId !== null && (int) ($r['chapter_id'] ?? 0) !== $chapterId) return false;
            if ($topicId !== null && (int) ($r['topic_id'] ?? 0) !== $topicId) return false;
            if ($subtopicId !== null && (int) ($r['sub_topic_id'] ?? 0) !== $subtopicId) return false;
            return true;
        };

        $attempted = $latest->filter($filter)->count();
        $available = $this->publishedQuestionCount(
            $courseId,
            $chapterId,
            $topicId,
            $subtopicId,
            $departmentId
        );

        return [
            'attempted' => $attempted,
            'available' => $available,
            'coverage' => $available > 0 ? round(($attempted / $available) * 100, 2) : null,
            'department_id' => $departmentId,
            'scope' => $courseId !== null || $chapterId !== null || $topicId !== null || $subtopicId !== null
                ? 'department_curriculum_filter'
                : 'department',
        ];
    }

    /**
     * Course inventory warnings: courses with fewer than the target number of
     * eligible published questions. Returns per-course counts.
     *
     * @return array<int, array{course_id:int,published:int,target:int,missing:int,affected_topics:array,awaiting_approval:int}>
     */
    public function courseInventory(?int $courseId = null): array
    {
        $target = (int) config('insights.thresholds.course_inventory_target', 10);
        $courses = \App\Models\Course::query();
        if ($courseId !== null) $courses->where('id', $courseId);
        $out = [];

        foreach ($courses->get() as $course) {
            $eligible = function ($query) {
                $query->where('approved', true)
                    ->where(function ($qq) {
                        $qq->whereNull('question_type')
                            ->orWhereNotIn('question_type', ['image', 'view_only', 'view-only']);
                    })
                    ->where(function ($qq) {
                        $qq->whereNull('visualization_type')
                            ->orWhereNotIn('visualization_type', ['image', 'view_only', 'view-only']);
                    });
            };

            $published = (int) Question::query()->where('course_id', $course->id)->where($eligible)->distinct('id')->count('id');
            $awaiting = (int) Question::query()->where('course_id', $course->id)->where('approved', false)->count();

            $chapterIds = \App\Models\Chapter::query()->where('course_id', $course->id)->pluck('id');
            $topicIds = \App\Models\Topic::query()->whereIn('chapter_id', $chapterIds)->pluck('id');
            $affected = [];
            if ($topicIds->isNotEmpty()) {
                $topicsWithQuestions = Question::query()
                    ->where('course_id', $course->id)
                    ->whereIn('topic_id', $topicIds)
                    ->where($eligible)
                    ->distinct()
                    ->pluck('topic_id')
                    ->map(fn ($id) => (int) $id)
                    ->all();
                $affected = $topicIds->map(fn ($id) => (int) $id)
                    ->diff($topicsWithQuestions)
                    ->values()
                    ->all();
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
