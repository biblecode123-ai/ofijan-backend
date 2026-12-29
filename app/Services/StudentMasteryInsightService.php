<?php

namespace App\Services;

use App\Models\Question;
use App\Models\StudentAnswer;
use App\Models\StandaloneQuizAnswer;
use App\Models\StandaloneQuizAttempt;
use App\Models\ExamAttempt;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Config;

/**
 * Mastery calculation following the student-insights specification:
 * mastery = correct (latest attempt per question) / answered (latest attempts).
 * Minimum evidence: 10 distinct answered questions.
 */
class StudentMasteryInsightService
{
    /**
     * Collect the latest answer row per distinct question for a student,
     * across both exam and standalone quiz pipelines.
     *
     * @return Collection of arrays: question_id, is_correct, answered_at, course_id, chapter_id, topic_id, sub_topic_id
     */
    public function latestAnswersForStudent(int $studentId): Collection
    {
        $rows = collect();

        // Exam pipeline
        $examAnswers = StudentAnswer::query()
            ->whereHas('attempt', function ($q) use ($studentId) {
                $q->where('user_id', $studentId);
            })
            ->with('question:id,course_id,chapter_id,topic_id,sub_topic_id,question_type,visualization_type,bloom_level,difficulty')
            ->get(['id', 'question_id', 'is_correct', 'answered_at', 'attempt_id']);

        foreach ($examAnswers as $a) {
            if (! $a->question || $this->isViewOnlyImage($a->question)) {
                continue;
            }
            $rows->push([
                'question_id' => (int) $a->question_id,
                'is_correct' => (bool) $a->is_correct,
                'answered_at' => $a->answered_at,
                'course_id' => $a->question->course_id,
                'chapter_id' => $a->question->chapter_id,
                'topic_id' => $a->question->topic_id,
                'sub_topic_id' => $a->question->sub_topic_id,
                'bloom_level' => $a->question->bloom_level,
                'difficulty' => $a->question->difficulty,
            ]);
        }

        // Telegram daily challenge pipeline (only linked students count)
        $telegramAnswers = \App\Models\TelegramDailyChallengeAnswer::query()
            ->where('user_id', $studentId)
            ->where('counts_for_mastery', true)
            ->where('status', 'accepted')
            ->with('question:id,course_id,chapter_id,topic_id,sub_topic_id,question_type,visualization_type,bloom_level,difficulty')
            ->get();

        foreach ($telegramAnswers as $a) {
            if (! $a->question || $this->isViewOnlyImage($a->question)) {
                continue;
            }
            $rows->push([
                'question_id' => (int) $a->question_id,
                'is_correct' => (bool) $a->is_correct,
                'answered_at' => $a->answered_at,
                'course_id' => $a->question->course_id,
                'chapter_id' => $a->question->chapter_id,
                'topic_id' => $a->question->topic_id,
                'sub_topic_id' => $a->question->sub_topic_id,
                'bloom_level' => $a->question->bloom_level,
                'difficulty' => $a->question->difficulty,
            ]);
        }

        // Standalone quiz pipeline
        $standaloneAnswers = StandaloneQuizAnswer::query()
            ->whereHas('attempt', function ($q) use ($studentId) {
                $q->where('user_id', $studentId);
            })
            ->with('question:id,course_id,chapter_id,topic_id,sub_topic_id,question_type,visualization_type,bloom_level,difficulty')
            ->get(['id', 'question_id', 'is_correct', 'answered_at', 'attempt_id']);

        foreach ($standaloneAnswers as $a) {
            if (! $a->question || $this->isViewOnlyImage($a->question)) {
                continue;
            }
            $rows->push([
                'question_id' => (int) $a->question_id,
                'is_correct' => (bool) $a->is_correct,
                'answered_at' => $a->answered_at,
                'course_id' => $a->question->course_id,
                'chapter_id' => $a->question->chapter_id,
                'topic_id' => $a->question->topic_id,
                'sub_topic_id' => $a->question->sub_topic_id,
                'bloom_level' => $a->question->bloom_level,
                'difficulty' => $a->question->difficulty,
            ]);
        }

        // Keep latest attempt per question
        $latest = $rows->groupBy('question_id')->map(function (Collection $g) {
            return $g->sortByDesc(function ($r) {
                return $r['answered_at'] ? $r['answered_at']->timestamp : 0;
            })->first();
        });

        return $latest->values();
    }

    public function isViewOnlyImage($question): bool
    {
        $type = strtolower((string) ($question->question_type ?? ''));
        $viz = strtolower((string) ($question->visualization_type ?? ''));
        return in_array($type, ['image', 'view_only', 'view-only'], true)
            || in_array($viz, ['view_only', 'view-only'], true);
    }

    /**
     * Compute mastery aggregate for a filtered set of latest answers.
     *
     * @param Collection $latestAnswers output of latestAnswersForStudent (or subset)
     * @param callable|null $filter fn(array): bool
     * @return array{answered:int,correct:int,mastery:float|null,status:string,enough_data:bool}
     */
    public function aggregate(Collection $latestAnswers, ?callable $filter = null): array
    {
        $filtered = $filter ? $latestAnswers->filter($filter)->values() : $latestAnswers;
        $answered = $filtered->count();
        $correct = $filtered->where('is_correct', true)->count();
        $minQuestions = (int) Config::get('insights.thresholds.mastery_min_questions', 10);

        if ($answered < $minQuestions) {
            return [
                'answered' => $answered,
                'correct' => $correct,
                'mastery' => null,
                'status' => 'Insufficient evidence',
                'enough_data' => false,
            ];
        }

        $mastery = $answered > 0 ? round(($correct / $answered) * 100, 2) : 0.0;
        $weakBelow = (int) Config::get('insights.mastery_status.weak_below', 50);
        $strongAt = (int) Config::get('insights.mastery_status.strong_at', 80);

        if ($mastery < $weakBelow) {
            $status = 'Weak';
        } elseif ($mastery < $strongAt) {
            $status = 'Improving';
        } else {
            $status = 'Strong';
        }

        return [
            'answered' => $answered,
            'correct' => $correct,
            'mastery' => $mastery,
            'status' => $status,
            'enough_data' => true,
        ];
    }

    public function studentMastery(int $studentId, ?int $courseId = null, ?int $chapterId = null, ?int $topicId = null, ?int $subtopicId = null): array
    {
        $latest = $this->latestAnswersForStudent($studentId);
        $filter = function ($r) use ($courseId, $chapterId, $topicId, $subtopicId) {
            if ($courseId !== null && (int) $r['course_id'] !== (int) $courseId) return false;
            if ($chapterId !== null && (int) $r['chapter_id'] !== (int) $chapterId) return false;
            if ($topicId !== null && (int) $r['topic_id'] !== (int) $topicId) return false;
            if ($subtopicId !== null && (int) $r['sub_topic_id'] !== (int) $subtopicId) return false;
            return true;
        };
        $hasFilter = $courseId !== null || $chapterId !== null || $topicId !== null || $subtopicId !== null;
        return $this->aggregate($latest, $hasFilter ? $filter : null);
    }
}
