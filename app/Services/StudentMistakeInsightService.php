<?php

namespace App\Services;

use App\Models\StudentAnswer;
use App\Models\StandaloneQuizAnswer;
use App\Services\StudentMasteryInsightService;
use Illuminate\Support\Collection;

/**
 * Repeated mistakes: a question answered incorrectly at least twice.
 * Revision list: questions whose latest attempt is wrong (not yet fixed).
 */
class StudentMistakeInsightService
{
    protected StudentMasteryInsightService $mastery;

    public function __construct(StudentMasteryInsightService $mastery)
    {
        $this->mastery = $mastery;
    }

    /**
     * Questions answered wrong 2+ times by the student, across both pipelines.
     *
     * @return Collection of question_id => wrong_count
     */
    public function repeatedMistakeQuestionIds(int $studentId): Collection
    {
        $wrongCounts = collect();

        $exam = StudentAnswer::query()
            ->select('student_answers.question_id')
            ->join('exam_attempts', 'exam_attempts.id', '=', 'student_answers.attempt_id')
            ->where('exam_attempts.user_id', $studentId)
            ->where('student_answers.is_correct', false)
            ->get();

        $standalone = StandaloneQuizAnswer::query()
            ->select('standalone_quiz_answers.question_id')
            ->join('standalone_quiz_attempts', 'standalone_quiz_attempts.id', '=', 'standalone_quiz_answers.attempt_id')
            ->where('standalone_quiz_attempts.user_id', $studentId)
            ->where('standalone_quiz_answers.is_correct', false)
            ->get();

        foreach ($exam->concat($standalone) as $r) {
            $wrongCounts[$r->question_id] = ($wrongCounts[$r->question_id] ?? 0) + 1;
        }

        return $wrongCounts->filter(fn ($c) => $c >= 2);
    }

    /**
     * Revision list: questions whose latest attempt is wrong.
     *
     * @return Collection of question_ids
     */
    public function revisionListQuestionIds(int $studentId): Collection
    {
        $latest = $this->mastery->latestAnswersForStudent($studentId);
        return $latest->where('is_correct', false)->pluck('question_id')->values();
    }

    /**
     * Forgotten topics: strong topics (mastery >=80) with no practice for 14 days.
     * Returns list of topic_ids.
     */
    public function forgottenTopicIds(int $studentId): Collection
    {
        $latest = $this->mastery->latestAnswersForStudent($studentId);
        $cutoff = now()->subDays((int) config('insights.thresholds.forgotten_days', 14));

        // Group latest answers by topic; compute mastery per topic
        $byTopic = $latest->groupBy('topic_id');
        $forgotten = collect();
        foreach ($byTopic as $topicId => $group) {
            if ($topicId === null) continue;
            $answered = $group->count();
            if ($answered < (int) config('insights.thresholds.mastery_min_questions', 10)) continue;
            $correct = $group->where('is_correct', true)->count();
            $mastery = $answered > 0 ? ($correct / $answered) * 100 : 0;
            if ($mastery < (int) config('insights.mastery_status.strong_at', 80)) continue;
            // no practice in 14 days?
            $lastPractice = $group->max('answered_at');
            if ($lastPractice && $lastPractice->lt($cutoff)) {
                $forgotten->push((int) $topicId);
            }
        }
        return $forgotten;
    }
}
