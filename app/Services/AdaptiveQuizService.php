<?php

namespace App\Services;

use App\Models\AdaptiveQuiz;
use App\Models\Question;
use App\Models\StudentTopicPerformance;
use App\Models\StudyQuizAnswer;
use Illuminate\Support\Facades\Log;

class AdaptiveQuizService
{
    /**
     * Get weak topics for a student based on performance data.
     * Returns topics with mastery_score < 60 or missing performance data.
     */
    public function getWeakTopics(int $studentId, int $limit = 10): array
    {
        $performances = StudentTopicPerformance::where('student_id', $studentId)
            ->where('total_questions', '>', 0)
            ->get();

        $weakTopics = [];

        foreach ($performances as $perf) {
            $mastery = $perf->total_questions > 0
                ? ($perf->correct_answers / $perf->total_questions) * 100
                : 0;

            if ($mastery < 60) {
                $weakTopics[] = [
                    'topic_id' => $perf->topic_id,
                    'mastery_score' => round($mastery, 2),
                    'total_questions' => $perf->total_questions,
                    'correct_answers' => $perf->correct_answers,
                    'wrong_answers' => $perf->wrong_answers,
                ];
            }
        }

        // Sort by mastery (lowest first = weakest topics first)
        usort($weakTopics, fn($a, $b) => $a['mastery_score'] <=> $b['mastery_score']);

        return array_slice($weakTopics, 0, $limit);
    }

    /**
     * Calculate topic distribution weights for quiz generation.
     * Weak topics get more questions, strong topics get fewer.
     */
    public function calculateTopicWeights(int $studentId, array $availableTopicIds): array
    {
        $performances = StudentTopicPerformance::where('student_id', $studentId)
            ->whereIn('topic_id', $availableTopicIds)
            ->get()
            ->keyBy('topic_id');

        $weights = [];

        foreach ($availableTopicIds as $topicId) {
            if ($performances->has($topicId)) {
                $perf = $performances[$topicId];
                $mastery = $perf->total_questions > 0
                    ? ($perf->correct_answers / $perf->total_questions) * 100
                    : 50; // Default to medium if no data

                // Inverse weight: lower mastery = higher weight
                // mastery 0% -> weight 10, mastery 50% -> weight 5, mastery 100% -> weight 1
                $weights[$topicId] = max(1, 10 - ($mastery / 11.11));
            } else {
                // No performance data = medium weight
                $weights[$topicId] = 5;
            }
        }

        return $weights;
    }

    /**
     * Generate an adaptive quiz weighted toward weak areas.
     */
    public function generateAdaptiveQuiz(
        int $studentId,
        int $size = 10,
        ?int $taskId = null,
        ?int $courseId = null,
        ?int $topicId = null
    ): ?array {
        $query = Question::where('approved', true);

        if ($courseId) {
            $query->where('course_id', $courseId);
        }
        if ($topicId) {
            $query->where('topic_id', $topicId);
        }

        $availableQuestions = $query->get();

        if ($availableQuestions->isEmpty()) {
            return null;
        }

        // Get unique topic IDs from available questions
        $availableTopicIds = $availableQuestions->pluck('topic_id')->filter()->unique()->values()->toArray();

        // Calculate weights
        $weights = !empty($availableTopicIds) && !$topicId
            ? $this->calculateTopicWeights($studentId, $availableTopicIds)
            : [];

        // Group questions by topic
        $questionsByTopic = $availableQuestions->groupBy('topic_id');

        // Distribute questions based on weights
        $selectedQuestions = $this->distributeQuestions($questionsByTopic, $weights, $size);

        // If not enough weighted questions, fill randomly
        if ($selectedQuestions->count() < $size) {
            $selectedIds = $selectedQuestions->pluck('id')->toArray();
            $remaining = $availableQuestions->whereNotIn('id', $selectedIds)
                ->random(min($size - $selectedQuestions->count(), $availableQuestions->count() - $selectedIds ? $availableQuestions->count() - count($selectedIds) : 0));
            $selectedQuestions = $selectedQuestions->concat($remaining);
        }

        $selectedQuestions = $selectedQuestions->take($size);

        // Build topic distribution metadata
        $topicDistribution = $selectedQuestions->groupBy('topic_id')
            ->map(fn($qs, $topicId) => [
                'topic_id' => $topicId,
                'question_count' => $qs->count(),
                'weight' => $weights[$topicId] ?? null,
            ])
            ->values()
            ->toArray();

        $weakTopics = $this->getWeakTopics($studentId);

        return [
            'questions' => $selectedQuestions,
            'size' => $selectedQuestions->count(),
            'weak_topics' => $weakTopics,
            'topic_distribution' => $topicDistribution,
        ];
    }

    /**
     * Distribute questions across topics based on weights.
     */
    protected function distributeQuestions(
        \Illuminate\Support\Collection $questionsByTopic,
        array $weights,
        int $size
    ): \Illuminate\Support\Collection {
        $selected = collect();
        $totalWeight = array_sum($weights);

        if ($totalWeight <= 0) {
            return collect();
        }

        foreach ($weights as $topicId => $weight) {
            $questions = $questionsByTopic->get($topicId, collect());
            if ($questions->isEmpty()) continue;

            $proportion = $weight / $totalWeight;
            $topicCount = max(1, (int) round($size * $proportion));

            $selected = $selected->concat($questions->random(min($topicCount, $questions->count())));
        }

        return $selected;
    }

    /**
     * Record quiz answers and calculate analytics.
     */
    public function recordQuizResult(
        AdaptiveQuiz $quiz,
        array $answers,
        int $studentId
    ): array {
        $score = 0;
        $topicResults = [];

        foreach ($answers as $answerData) {
            $questionId = $answerData['question_id'] ?? null;
            $selectedOptionId = $answerData['selected_option_id'] ?? null;

            if (!$questionId) continue;

            $question = Question::find($questionId);
            if (!$question) continue;

            $isCorrect = false;

            if ($selectedOptionId) {
                $option = \App\Models\QuestionOption::where('question_id', $questionId)
                    ->where('id', $selectedOptionId)
                    ->first();
                if ($option && $option->is_correct) {
                    $isCorrect = true;
                    $score++;
                }
            }

            // Track per-topic results
            $topicId = $question->topic_id;
            if (!isset($topicResults[$topicId])) {
                $topicResults[$topicId] = ['correct' => 0, 'total' => 0];
            }
            $topicResults[$topicId]['total']++;
            if ($isCorrect) {
                $topicResults[$topicId]['correct']++;
            }

            StudyQuizAnswer::create([
                'study_quiz_id' => $quiz->id,
                'question_id' => $questionId,
                'selected_option_id' => $selectedOptionId,
                'is_correct' => $isCorrect,
            ]);
        }

        $quiz->update([
            'score' => $score,
            'status' => 'completed',
            'metadata' => array_merge($quiz->metadata ?? [], [
                'topic_results' => $topicResults,
                'completed_at' => now()->toIso8601String(),
            ]),
        ]);

        return [
            'score' => $score,
            'total' => $quiz->size,
            'percentage' => $quiz->size > 0 ? round(($score / $quiz->size) * 100, 2) : 0,
            'topic_results' => $topicResults,
        ];
    }

    /**
     * Get adaptive quiz history for a student.
     */
    public function getQuizHistory(int $studentId, int $perPage = 20)
    {
        return AdaptiveQuiz::where('student_id', $studentId)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get improvement analytics: compare recent quizzes vs older quizzes.
     */
    public function getImprovementAnalytics(int $studentId): array
    {
        $allQuizzes = AdaptiveQuiz::where('student_id', $studentId)
            ->where('status', 'completed')
            ->orderBy('created_at', 'asc')
            ->get();

        if ($allQuizzes->count() < 2) {
            return ['message' => 'Need at least 2 completed quizzes for analytics'];
        }

        $midpoint = (int) ceil($allQuizzes->count() / 2);
        $olderQuizzes = $allQuizzes->slice(0, $midpoint);
        $recentQuizzes = $allQuizzes->slice($midpoint);

        $olderAvg = $olderQuizzes->avg(fn($q) => $q->size > 0 ? ($q->score / $q->size) * 100 : 0);
        $recentAvg = $recentQuizzes->avg(fn($q) => $q->size > 0 ? ($q->score / $q->size) * 100 : 0);

        return [
            'older_average' => round($olderAvg, 2),
            'recent_average' => round($recentAvg, 2),
            'improvement' => round($recentAvg - $olderAvg, 2),
            'total_quizzes' => $allQuizzes->count(),
        ];
    }
}
