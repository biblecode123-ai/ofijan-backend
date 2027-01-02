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
        $this->applyCurriculumFilters($query, $departmentId, $courseId, $chapterId, $topicId, $subtopicId);

        return $query->distinct()
            ->orderBy('q.id')
            ->pluck('q.id')
            ->map(fn ($id) => (int) $id)
            ->values();
    }

    private function applyCurriculumFilters(
        $query,
        int $departmentId,
        ?int $courseId,
        ?int $chapterId,
        ?int $topicId,
        ?int $subtopicId
    ): void {
        $filters = array_filter([
            'course_id' => $courseId,
            'chapter_id' => $chapterId,
            'topic_id' => $topicId,
            'sub_topic_id' => $subtopicId,
        ], fn ($value) => $value !== null);

        if (empty($filters)) {
            return;
        }

        // Match all requested dimensions against one curriculum location. The
        // selected department mapping handles the primary location; the
        // mapping subquery adds any approved secondary location in this same
        // department. This avoids mixing a course from one mapping with a topic
        // from another mapping or another department.
        $query->where(function ($scope) use ($departmentId, $filters) {
            $scope->where(function ($primary) use ($filters) {
                foreach ($filters as $column => $value) {
                    $primary->whereRaw(
                        $this->departmentScope->curriculumColumnExpression($column) . ' = ?',
                        [$value]
                    );
                }
            });

            if (! Schema::hasTable('question_curriculum_mappings')) {
                return;
            }

            $hasCourseDepartment = Schema::hasTable('course_department');
            $coursesHaveDepartmentId = Schema::hasColumn('courses', 'department_id');

            $scope->orWhereIn('q.id', function ($mapping) use (
                $departmentId,
                $filters,
                $hasCourseDepartment,
                $coursesHaveDepartmentId
            ) {
                $mapping->select('qcm.question_id')
                    ->from('question_curriculum_mappings as qcm')
                    ->join('questions as mapped_q', 'mapped_q.id', '=', 'qcm.question_id')
                    ->where('qcm.status', 'approved')
                    ->where(function ($department) use ($departmentId, $hasCourseDepartment, $coursesHaveDepartmentId) {
                        $department->where('qcm.department_id', $departmentId);
                        if ($hasCourseDepartment) {
                            $department->orWhereExists(function ($pivot) use ($departmentId) {
                                $pivot->selectRaw('1')
                                    ->from('course_department as cd')
                                    ->whereColumn('cd.course_id', DB::raw('COALESCE(qcm.course_id, mapped_q.course_id)'))
                                    ->where('cd.department_id', $departmentId);
                            });
                        }
                        if ($coursesHaveDepartmentId) {
                            $department->orWhereExists(function ($course) use ($departmentId) {
                                $course->selectRaw('1')
                                    ->from('courses as cdept')
                                    ->whereColumn('cdept.id', DB::raw('COALESCE(qcm.course_id, mapped_q.course_id)'))
                                    ->where('cdept.department_id', $departmentId);
                            });
                        }
                    });

                foreach ($filters as $column => $value) {
                    $mapping->whereRaw('COALESCE(qcm.' . $column . ', mapped_q.' . $column . ') = ?', [$value]);
                }
            });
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

        $coverage = round(($attempted / $available) * 100, 4);
        $locations = $this->departmentScope->locationsForDepartment((int) $departmentId)
            ->whereIn('question_id', $eligibleIds->all())
            ->get(['question_id', 'course_id']);
        $courseQuestionIds = $locations
            ->filter(fn ($row) => ! empty($row->course_id))
            ->groupBy('course_id')
            ->map(fn ($rows) => $rows->pluck('question_id')->map(fn ($id) => (int) $id)->unique()->values());
        $courseNames = DB::table('courses')->whereIn('id', $courseQuestionIds->keys())->pluck('name', 'id');
        $byCourse = $courseQuestionIds->map(function ($questionIds, $courseId) use ($latest, $courseNames) {
            $lookup = array_fill_keys($questionIds->all(), true);
            $answered = $latest->filter(fn ($answer) => isset($lookup[(int) ($answer['question_id'] ?? 0)]));
            return [
                'course_id' => (int) $courseId,
                'course_name' => (string) ($courseNames[$courseId] ?? 'Course'),
                'answered' => $answered->count(),
                'eligible' => $questionIds->count(),
                'unanswered' => max(0, $questionIds->count() - $answered->count()),
                'coverage' => $questionIds->isNotEmpty() ? round(($answered->count() / $questionIds->count()) * 100, 4) : 0,
            ];
        })->sortBy('course_name')->values()->all();

        $weekStart = now()->startOfWeek();
        $firstAnswers = $this->masteryAnswers()->forStudent($studentId);
        $eligibleLookup = array_fill_keys($eligibleIds->all(), true);
        $firstByQuestion = $firstAnswers
            ->filter(fn ($answer) => isset($eligibleLookup[(int) $answer->question_id]))
            ->groupBy('question_id')
            ->map(fn ($answers) => $answers->sortBy('answered_at')->first());
        $newThisWeek = $firstByQuestion->filter(fn ($answer) => $answer->answered_at && $answer->answered_at->greaterThanOrEqualTo($weekStart))->count();

        $latestAttempt = DB::table('exam_attempts as ea')
            ->where('ea.user_id', $studentId)
            ->whereNull('ea.deleted_at')
            ->whereIn('ea.status', ['completed', 'submitted'])
            ->orderByRaw('COALESCE(ea.completed_at, ea.end_time, ea.updated_at) DESC')
            ->first(['ea.id', 'ea.exam_id', 'ea.completed_at', 'ea.end_time']);
        $latestAttemptStats = null;
        if ($latestAttempt) {
            $attemptRows = DB::table('student_answers as sa')
                ->join('questions as q', 'q.id', '=', 'sa.question_id')
                ->where('sa.attempt_id', $latestAttempt->id)
                ->whereNull('sa.deleted_at')
                ->whereNotNull('sa.is_correct')
                ->whereIn('sa.question_id', $eligibleIds->all())
                ->groupBy('sa.question_id')
                ->selectRaw('sa.question_id, MAX(sa.is_correct) as correct')
                ->get();
            $latestAttemptStats = [
                'attempt_id' => (int) $latestAttempt->id,
                'answered' => $attemptRows->count(),
                'correct' => $attemptRows->where('correct', 1)->count(),
                'date' => $latestAttempt->completed_at ?? $latestAttempt->end_time,
            ];
        }

        $allLatestAnswers = $this->mastery->latestAnswersForStudent($studentId);
        $answeredOutsideEligible = $allLatestAnswers->filter(
            fn ($answer) => ! isset($eligibleLookup[(int) ($answer['question_id'] ?? 0)])
        )->count();
        $hasAnyAttempts = DB::table('exam_attempts')->where('user_id', $studentId)
            ->whereNull('deleted_at')->exists();
        $hasCompletedAttempts = DB::table('exam_attempts')->where('user_id', $studentId)
            ->whereNull('deleted_at')->whereIn('status', ['completed', 'submitted'])->exists();

        return [
            'attempted' => $attempted,
            'available' => $available,
            'coverage' => $coverage,
            'department_id' => (int) $departmentId,
            'scope' => 'department',
            'reason' => null,
            'status' => ($attempted === 0 && $hasAnyAttempts) ? 'attempts_without_eligible_answers' : 'available',
            'diagnostics' => [
                'valid_latest_answers' => $allLatestAnswers->count(),
                'answered_outside_eligible' => $answeredOutsideEligible,
                'has_completed_attempts' => $hasCompletedAttempts,
                'has_any_attempts' => $hasAnyAttempts,
            ],
            'by_course' => $byCourse,
            'new_questions_this_week' => $newThisWeek,
            'latest_attempt' => $latestAttemptStats,
        ];
    }

    private function masteryAnswers(): App\Services\Analytics\ValidAnswers
    {
        return app(\App\Services\Analytics\ValidAnswers::class);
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
            $courseExpression = $this->departmentScope->curriculumColumnExpression('course_id');
            $topicExpression = $this->departmentScope->curriculumColumnExpression('topic_id');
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
            $topicExpression = 'q.topic_id';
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
                    ->whereRaw($topicExpression . ' = ?', [$topicId])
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
