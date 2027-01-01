<?php

namespace App\Services;

use App\Models\Question;
use App\Models\StandaloneQuizAttempt;
use App\Models\ExamAttempt;
use App\Services\Analytics\ValidAnswers;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Mastery calculation following the student-insights specification:
 * mastery = correct (latest attempt per question) / answered (latest attempts).
 * Minimum evidence: 10 distinct answered questions.
 */
class StudentMasteryInsightService
{
    /** @var array<int, Collection> latest answers, kept while one request or job runs */
    private array $latest = [];

    public function __construct(private readonly ValidAnswers $answers)
    {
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

        // Match either the question's legacy primary columns or an approved
        // secondary curriculum place. Both represent valid curriculum ownership.
        $mappedQuestionIds = [];
        if ($hasFilter && Schema::hasTable('question_curriculum_mappings')) {
            $mappingQuery = DB::table('question_curriculum_mappings')
                ->where('status', 'approved');
            if ($courseId !== null) $mappingQuery->where('course_id', $courseId);
            if ($chapterId !== null) $mappingQuery->where('chapter_id', $chapterId);
            if ($topicId !== null) $mappingQuery->where('topic_id', $topicId);
            if ($subtopicId !== null) $mappingQuery->where('sub_topic_id', $subtopicId);
            if (Schema::hasColumn('question_curriculum_mappings', 'deleted_at')) {
                $mappingQuery->whereNull('deleted_at');
            }
            $mappedQuestionIds = array_fill_keys(
                $mappingQuery->pluck('question_id')->map(fn ($id) => (int) $id)->all(),
                true
            );
        }

        $filter = function ($r) use ($courseId, $chapterId, $topicId, $subtopicId, $mappedQuestionIds) {
            $matchesPrimary = true;
            if ($courseId !== null && (int) ($r['course_id'] ?? 0) !== $courseId) $matchesPrimary = false;
            if ($chapterId !== null && (int) ($r['chapter_id'] ?? 0) !== $chapterId) $matchesPrimary = false;
            if ($topicId !== null && (int) ($r['topic_id'] ?? 0) !== $topicId) $matchesPrimary = false;
            if ($subtopicId !== null && (int) ($r['sub_topic_id'] ?? 0) !== $subtopicId) $matchesPrimary = false;

            return $matchesPrimary || isset($mappedQuestionIds[(int) ($r['question_id'] ?? 0)]);
        };

        return $this->aggregate($latest, $hasFilter ? $filter : null);
    }
}
