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
    protected StudentDepartmentQuestionBankScope $departmentScope;

    public function __construct(
        StudentMasteryInsightService $mastery,
        StudentDepartmentQuestionBankScope $departmentScope
    ) {
        $this->mastery = $mastery;
        $this->departmentScope = $departmentScope;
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
        // This is the exact same eligible bank used by the student's
        // question-bank summary. Only optional curriculum filters are added.
        $query = $this->departmentScope->eligibleForPractice($departmentId);
        $this->applyCurriculumFilter($query, 'course_id', $courseId, $departmentId);
        $this->applyCurriculumFilter($query, 'chapter_id', $chapterId, $departmentId);
        $this->applyCurriculumFilter($query, 'topic_id', $topicId, $departmentId);
        $this->applyCurriculumFilter($query, 'sub_topic_id', $subtopicId, $departmentId);

        return $query->distinct()
            ->orderBy('q.id')
            ->pluck('q.id')
            ->map(fn ($id) => (int) $id)
            ->values();
    }

    private function applyCurriculumFilter($query, string $column, ?int $value, int $departmentId): void
    {
        if ($value === null) {
            return;
        }

        // Course attribution follows the department-specific primary mapping
        // selected by StudentQuestionBankController, not arbitrary mappings
        // belonging to another department.
        if ($column === 'course_id') {
            $query->whereRaw($this->departmentScope->courseIdExpression() . ' = ?', [$value]);
            return;
        }

        // Chapter/topic/subtopic performance uses the question's primary
        // curriculum columns, matching the student question-bank hierarchy.
        if (Schema::hasColumn('questions', $column)) {
            $query->where('q.' . $column, $value);
        } else {
            $query->whereRaw('1 = 0');
        }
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
     * @return array{attempted:int|null,available:int|null,coverage:float|null,department_id:int|null,scope:string,reason:?string,status:string}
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
                'attempted' => null,
                'available' => null,
                'coverage' => null,
                'department_id' => null,
                'scope' => 'department',
                'reason' => 'Assign a department to your profile to calculate question-bank coverage.',
                'status' => 'department_unavailable',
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
                'status' => 'no_eligible_questions',
            ];
        }

        return [
            'attempted' => $attempted,
            'available' => $available,
            'coverage' => round(($attempted / $available) * 100, 2),
            'department_id' => (int) $departmentId,
            'scope' => 'department',
            'reason' => null,
            'status' => 'available',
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
        $courses = \App\Models\Course::query();

        if ($courseId !== null) {
            $courses->where('id', $courseId);
        }
        if ($departmentId !== null) {
            $courses->whereHas('departments', fn ($q) => $q->where('departments.id', $departmentId));
        }
        if (Schema::hasColumn('courses', 'deleted_at')) {
            $courses->whereNull('deleted_at');
        }

        if ($departmentId !== null) {
            $publishedBase = $this->departmentScope->eligibleForPractice($departmentId);
            $awaitingBase = $this->departmentScope->forDepartment($departmentId)->where('q.approved', false);
            $courseExpression = $this->departmentScope->courseIdExpression();
        } else {
            $publishedBase = DB::table('questions as q')
                ->where('q.approved', true)
                ->whereNull('q.deleted_at')
                ->where(function ($q) {
                    $q->whereNull('q.question_type')->orWhereNotIn('q.question_type', ['image', 'view_only', 'view-only']);
                })
                ->where(function ($q) {
                    $q->whereNull('q.visualization_type')->orWhereNotIn('q.visualization_type', ['view_only', 'view-only']);
                });
            $awaitingBase = DB::table('questions as q')
                ->where('q.approved', false)
                ->whereNull('q.deleted_at');
            $courseExpression = 'q.course_id';
        }

        $out = [];
        foreach ($courses->get() as $course) {
            $published = (int) (clone $publishedBase)
                ->whereRaw($courseExpression . ' = ?', [$course->id])
                ->distinct()
                ->count('q.id');

            $awaiting = (int) (clone $awaitingBase)
                ->whereRaw($courseExpression . ' = ?', [$course->id])
                ->distinct()
                ->count('q.id');

            $chapterIds = \App\Models\Chapter::query()->where('course_id', $course->id)->pluck('id');
            $topicIds = \App\Models\Topic::query()->whereIn('chapter_id', $chapterIds)->pluck('id');
            $affected = [];

            foreach ($topicIds as $topicId) {
                $topicCount = (int) (clone $publishedBase)
                    ->whereRaw($courseExpression . ' = ?', [$course->id])
                    ->where('q.topic_id', $topicId)
                    ->distinct()
                    ->count('q.id');

                if ($topicCount === 0) {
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
