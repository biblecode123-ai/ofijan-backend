<?php

namespace App\Services;

use App\Models\Question;
use App\Models\User;

/**
 * Department-scoped question-bank coverage.
 *
 * Numerator and denominator are calculated from the same set of eligible
 * question IDs, so a student can never be credited for attempting questions
 * outside the denominator's department bank.
 */
class StudentCoverageInsightService
{
    protected StudentMasteryInsightService $mastery;
    protected StudentQuestionBankEligibilityService $eligibility;

    public function __construct(
        StudentMasteryInsightService $mastery,
        StudentQuestionBankEligibilityService $eligibility
    ) {
        $this->mastery = $mastery;
        $this->eligibility = $eligibility;
    }

    public function publishedQuestionCount(
        ?int $courseId = null,
        ?int $chapterId = null,
        ?int $topicId = null,
        ?int $subtopicId = null,
        ?int $departmentId = null
    ): int {
        if (!$departmentId) {
            return 0;
        }

        return $this->eligibility->eligibleQuestionIds(
            $departmentId,
            $courseId,
            $chapterId,
            $topicId,
            $subtopicId
        )->count();
    }

    /**
     * @return array{attempted:int|null,available:int|null,coverage:float|null,department_id:int|null,status:string}
     */
    public function coverageForStudent(
        int $studentId,
        ?int $courseId = null,
        ?int $chapterId = null,
        ?int $topicId = null,
        ?int $subtopicId = null
    ): array {
        // department_id is the canonical student department field used by
        // blueprint readiness and department-scoped entitlements. Never fall
        // back to a global question count when the profile has no department.
        $departmentId = User::query()->whereKey($studentId)->value('department_id');
        if (!$departmentId) {
            return [
                'attempted' => null,
                'available' => null,
                'coverage' => null,
                'department_id' => null,
                'status' => 'department_unavailable',
            ];
        }

        $eligibleIds = $this->eligibility->eligibleQuestionIds(
            (int) $departmentId,
            $courseId,
            $chapterId,
            $topicId,
            $subtopicId
        );
        $available = $eligibleIds->count();

        // Use exactly the same question-ID population as the denominator.
        // latestAnswersForStudent already deduplicates repeat attempts by ID.
        $latest = $this->mastery->latestAnswersForStudent($studentId);
        $attempted = $latest->whereIn('question_id', $eligibleIds->all())->count();

        if ($available <= 0) {
            return [
                'attempted' => $attempted,
                'available' => 0,
                'coverage' => null,
                'department_id' => (int) $departmentId,
                'status' => 'no_eligible_questions',
            ];
        }

        return [
            'attempted' => $attempted,
            'available' => $available,
            'coverage' => round(($attempted / $available) * 100, 2),
            'department_id' => (int) $departmentId,
            'status' => 'available',
        ];
    }

    /**
     * Course inventory warnings: courses with fewer than the target number of
     * eligible published questions. Returns per-course counts.
     */
    public function courseInventory(?int $courseId = null): array
    {
        $target = (int) config('insights.thresholds.course_inventory_target', 10);
        $courses = \App\Models\Course::query();
        if ($courseId !== null) $courses->where('id', $courseId);
        $out = [];
        foreach ($courses->get() as $course) {
            $published = (int) Question::query()
                ->where('course_id', $course->id)
                ->where('approved', true)
                ->whereNull('deleted_at')
                ->where(function ($qq) {
                    $qq->whereNull('question_type')->orWhereNotIn('question_type', ['image', 'view_only', 'view-only']);
                })
                ->where(function ($qq) {
                    $qq->whereNull('visualization_type')->orWhereNotIn('visualization_type', ['view_only', 'view-only']);
                })
                ->count();
            $awaiting = (int) Question::query()
                ->where('course_id', $course->id)
                ->where('approved', false)
                ->whereNull('deleted_at')
                ->count();

            $chapterIds = \App\Models\Chapter::query()->where('course_id', $course->id)->pluck('id');
            $topicIds = \App\Models\Topic::query()->whereIn('chapter_id', $chapterIds)->pluck('id');
            $affected = [];
            foreach ($topicIds as $tid) {
                $count = Question::query()
                    ->where('course_id', $course->id)
                    ->where('topic_id', $tid)
                    ->where('approved', true)
                    ->whereNull('deleted_at')
                    ->where(function ($qq) {
                        $qq->whereNull('question_type')->orWhereNotIn('question_type', ['image', 'view_only', 'view-only']);
                    })
                    ->where(function ($qq) {
                        $qq->whereNull('visualization_type')->orWhereNotIn('visualization_type', ['view_only', 'view-only']);
                    })
                    ->count();
                if ($count === 0) $affected[] = (int) $tid;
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
