<?php

namespace App\Services;

use App\Models\Question;
use App\Models\StandaloneQuizAttempt;
use App\Models\ExamAttempt;
use App\Services\Analytics\ValidAnswers;
use App\Services\Question\QuestionMappingService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Config;

/**
 * Mastery calculation following the student-insights specification:
 * mastery = correct (latest attempt per question) / answered (latest attempts).
 * Minimum evidence: 10 distinct answered questions.
 */
class StudentMasteryInsightService
{
    /** @var array<int, Collection> latest answers, kept while one request or job runs */
    private array $latest = [];
    /** @var array<int, array<int, array<int, array>>> */
    private array $locations = [];

    public function __construct(
        private readonly ValidAnswers $answers,
        private readonly QuestionMappingService $questionMappings
    ) {
    }

    /**
     * The newest valid answer to each question (see ValidAnswers).
     *
     * @return Collection of arrays: question_id, is_correct, answered_at, course_id, chapter_id, topic_id, sub_topic_id
     */
    public function latestAnswersForStudent(int $studentId): Collection
    {
        return $this->latest[$studentId] ??= $this->answers->latestForStudent($studentId)
            ->map(fn ($answer) => (array) $answer);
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
        $hasFilter = $courseId !== null || $chapterId !== null || $topicId !== null || $subtopicId !== null;
        if (!$hasFilter) {
            return $this->aggregate($latest);
        }

        // Questions may have approved secondary curriculum locations. Filtering
        // the answer's legacy questions.course_id/topic_id columns alone drops
        // valid evidence for those courses/topics. Load every approved location
        // once per student and match all requested dimensions on the same place.
        if (!array_key_exists($studentId, $this->locations)) {
            $questionIds = $latest->pluck('question_id')->map(fn ($id) => (int) $id)->unique()->values()->all();
            $this->locations[$studentId] = $this->questionMappings->locationsForQuestions($questionIds);
        }
        $locations = $this->locations[$studentId];
        $filter = function ($answer) use ($locations, $courseId, $chapterId, $topicId, $subtopicId) {
            foreach ($locations[(int) $answer['question_id']] ?? [] as $location) {
                if ($courseId !== null && (int) ($location['course_id'] ?? 0) !== $courseId) continue;
                if ($chapterId !== null && (int) ($location['chapter_id'] ?? 0) !== $chapterId) continue;
                if ($topicId !== null && (int) ($location['topic_id'] ?? 0) !== $topicId) continue;
                if ($subtopicId !== null && (int) ($location['sub_topic_id'] ?? 0) !== $subtopicId) continue;
                return true;
            }
            return false;
        };

        return $this->aggregate($latest, $filter);
    }
}
