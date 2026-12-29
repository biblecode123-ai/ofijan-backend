<?php

namespace App\Services;

use App\Models\Question;
use App\Services\StudentMasteryInsightService;
use Illuminate\Support\Facades\Config;

/**
 * Coverage = distinct questions attempted / published questions available in scope.
 */
class StudentCoverageInsightService
{
    protected StudentMasteryInsightService $mastery;

    public function __construct(StudentMasteryInsightService $mastery)
    {
        $this->mastery = $mastery;
    }

    public function publishedQuestionCount(?int $courseId = null, ?int $chapterId = null, ?int $topicId = null, ?int $subtopicId = null): int
    {
        $q = Question::query()->where('approved', true);
        if ($courseId !== null) $q->where('course_id', $courseId);
        if ($chapterId !== null) $q->where('chapter_id', $chapterId);
        if ($topicId !== null) $q->where('topic_id', $topicId);
        if ($subtopicId !== null) $q->where('sub_topic_id', $subtopicId);
        // Exclude view-only image questions
        $q->where(function ($qq) {
            $qq->whereNull('question_type')
                ->orWhereNotIn('question_type', ['image', 'view_only', 'view-only']);
        });
        $q->where(function ($qq) {
            $qq->whereNull('visualization_type')
                ->orWhereNotIn('visualization_type', ['view_only', 'view-only']);
        });
        return (int) $q->count();
    }

    /**
     * @return array{attempted:int,available:int,coverage:float|null}
     */
    public function coverageForStudent(int $studentId, ?int $courseId = null, ?int $chapterId = null, ?int $topicId = null, ?int $subtopicId = null): array
    {
        $latest = $this->mastery->latestAnswersForStudent($studentId);
        $filter = function ($r) use ($courseId, $chapterId, $topicId, $subtopicId) {
            if ($courseId !== null && (int) $r['course_id'] !== (int) $courseId) return false;
            if ($chapterId !== null && (int) $r['chapter_id'] !== (int) $chapterId) return false;
            if ($topicId !== null && (int) $r['topic_id'] !== (int) $topicId) return false;
            if ($subtopicId !== null && (int) $r['sub_topic_id'] !== (int) $subtopicId) return false;
            return true;
        };
        $hasFilter = $courseId !== null || $chapterId !== null || $topicId !== null || $subtopicId !== null;
        $attempted = $hasFilter ? $latest->filter($filter)->count() : $latest->count();
        $available = $this->publishedQuestionCount($courseId, $chapterId, $topicId, $subtopicId);

        if ($available <= 0) {
            return ['attempted' => $attempted, 'available' => 0, 'coverage' => null];
        }
        return [
            'attempted' => $attempted,
            'available' => $available,
            'coverage' => round(($attempted / $available) * 100, 2),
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
            $published = (int) Question::query()
                ->where('course_id', $course->id)
                ->where('approved', true)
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
                ->count();
            // affected topics: topics of this course with zero published questions
            $chapterIds = \App\Models\Chapter::query()->where('course_id', $course->id)->pluck('id');
            $topicIds = \App\Models\Topic::query()->whereIn('chapter_id', $chapterIds)->pluck('id');
            $affected = [];
            foreach ($topicIds as $tid) {
                $c = Question::query()
                    ->where('course_id', $course->id)
                    ->where('topic_id', $tid)
                    ->where('approved', true)
                    ->where(function ($qq) {
                        $qq->whereNull('question_type')->orWhereNotIn('question_type', ['image', 'view_only', 'view-only']);
                    })
                    ->count();
                if ($c === 0) $affected[] = (int) $tid;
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
