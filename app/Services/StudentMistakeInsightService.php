<?php

namespace App\Services;

use App\Services\StudentMasteryInsightService;
use App\Services\Analytics\ValidAnswers;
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
        return app(ValidAnswers::class)->forStudent($studentId)
            ->where('is_correct', false)
            ->countBy('question_id')
            ->filter(fn ($count) => $count >= 2);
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
     * Topics practiced before but not for 14 days or more. A revision reminder,
     * not proof of forgetting. Topics never practiced are not listed.
     *
     * @return Collection<int, array{topic_id:int,last_practice:string,days_since:int,questions:int,previous_mastery:?float}>
     */
    public function topicsToRevise(int $studentId): Collection
    {
        $days = (int) config('insights.thresholds.forgotten_days', 14);
        $enough = (int) config('insights.thresholds.mastery_min_questions', 10);

        return $this->mastery->latestAnswersForStudent($studentId)
            ->whereNotNull('topic_id')
            ->groupBy('topic_id')
            ->map(function ($answers, $topicId) use ($enough) {
                $last = $answers->max('answered_at');
                $count = $answers->count();

                return [
                    'topic_id' => (int) $topicId,
                    'last_practice' => $last->copy()->timezone(config('insights.timezone'))->toDateString(),
                    'days_since' => (int) $last->diffInDays(now()),
                    'questions' => $count,
                    'previous_mastery' => $count >= $enough ? round($answers->where('is_correct', true)->count() / $count * 100, 2) : null,
                ];
            })
            ->filter(fn ($topic) => $topic['days_since'] >= $days)
            ->sortByDesc('days_since')
            ->values();
    }

    public function forgottenTopicIds(int $studentId): Collection
    {
        return $this->topicsToRevise($studentId)->pluck('topic_id');
    }
}
