<?php

namespace App\Services;

use App\Models\ExamAttempt;
use App\Models\Question;
use App\Models\StudentAnswer;
use App\Models\Topic;
use Illuminate\Support\Facades\DB;

class StudentPerformanceService
{
    private ?int $studentId;
    private int $minAttemptsThreshold = 5;
    private int $globalMinAttempts = 20;

    public function __construct(?int $studentId = null)
    {
        $this->studentId = $studentId;
    }

    public function setStudentId(int $studentId): self
    {
        $this->studentId = $studentId;
        return $this;
    }

    public function getPerformance(?int $studentId = null): array
    {
        $studentId = $studentId ?? $this->studentId;
        
        if (!$studentId) {
            return ['error' => 'Student ID required'];
        }

        return [
            'overall_performance' => $this->getOverallPerformance($studentId),
            'topic_analysis' => $this->getTopicAnalysis($studentId),
            'weak_topics' => $this->getWeakTopics($studentId),
            'strong_topics' => $this->getStrongTopics($studentId),
            'question_type_analysis' => $this->getQuestionTypeAnalysis($studentId),
            'recommendations' => $this->generateRecommendations($studentId),
            'challenge_questions' => $this->getChallengeQuestions($studentId),
        ];
    }

    private function getOverallPerformance(int $studentId): array
    {
        $stats = StudentAnswer::whereHas('attempt', function ($query) use ($studentId) {
            $query->where('user_id', $studentId);
        })
        ->select(
            DB::raw('COUNT(*) as total_attempted'),
            DB::raw('SUM(CASE WHEN is_correct = 1 THEN 1 ELSE 0 END) as correct_count'),
            DB::raw('SUM(CASE WHEN is_correct = 0 THEN 1 ELSE 0 END) as wrong_count')
        )
        ->first();

        $total = $stats->total_attempted ?? 0;
        $correct = $stats->correct_count ?? 0;
        $wrong = $stats->wrong_count ?? 0;
        $accuracy = $total > 0 ? round(($correct / $total) * 100, 1) : 0;

        return [
            'total_questions_attempted' => (int) $total,
            'correct_answers' => (int) $correct,
            'wrong_answers' => (int) $wrong,
            'accuracy_percentage' => $accuracy,
        ];
    }

    private function getTopicAnalysis(int $studentId): array
    {
        $questionIds = Question::whereNotNull('topic_id')->pluck('id');
        
        $topics = Topic::whereNotNull('topic_name')->get();
        
        $result = [];
        
        foreach ($topics as $topic) {
            $topicQuestionIds = Question::where('topic_id', $topic->id)->pluck('id');
            
            if ($topicQuestionIds->isEmpty()) {
                continue;
            }

            $stats = StudentAnswer::whereHas('attempt', function ($query) use ($studentId) {
                $query->where('user_id', $studentId);
            })
            ->whereIn('question_id', $topicQuestionIds)
            ->select(
                DB::raw('COUNT(*) as total_attempted'),
                DB::raw('SUM(CASE WHEN is_correct = 1 THEN 1 ELSE 0 END) as correct_count'),
                DB::raw('SUM(CASE WHEN is_correct = 0 THEN 1 ELSE 0 END) as wrong_count')
            )
            ->first();

            $total = $stats->total_attempted ?? 0;
            if ($total == 0) {
                continue;
            }

            $correct = $stats->correct_count ?? 0;
            $wrong = $stats->wrong_count ?? 0;
            $accuracy = round(($correct / $total) * 100, 1);

            $classification = 'average';
            if ($accuracy >= 80) {
                $classification = 'strong';
            } elseif ($accuracy < 50) {
                $classification = 'weak';
            }

            $result[] = [
                'topic_id' => $topic->id,
                'topic_name' => $topic->topic_name,
                'total_attempted' => (int) $total,
                'correct_answers' => (int) $correct,
                'wrong_answers' => (int) $wrong,
                'accuracy_percentage' => $accuracy,
                'classification' => $classification,
            ];
        }

        usort($result, function ($a, $b) {
            return $b['total_attempted'] - $a['total_attempted'];
        });

        return $result;
    }

    private function getWeakTopics(int $studentId): array
    {
        $topicAnalysis = $this->getTopicAnalysis($studentId);
        
        return array_values(array_filter($topicAnalysis, function ($topic) {
            return $topic['classification'] === 'weak';
        }));
    }

    private function getStrongTopics(int $studentId): array
    {
        $topicAnalysis = $this->getTopicAnalysis($studentId);
        
        return array_values(array_filter($topicAnalysis, function ($topic) {
            return $topic['classification'] === 'strong';
        }));
    }

    private function getQuestionTypeAnalysis(int $studentId): array
    {
        $types = StudentAnswer::whereHas('attempt', function ($query) use ($studentId) {
            $query->where('user_id', $studentId);
        })
        ->join('questions', 'student_answers.question_id', '=', 'questions.id')
        ->select(
            'questions.question_type',
            DB::raw('COUNT(*) as total_attempted'),
            DB::raw('SUM(CASE WHEN student_answers.is_correct = 1 THEN 1 ELSE 0 END) as correct_count')
        )
        ->groupBy('questions.question_type')
        ->get();

        $result = [];
        $strongestType = null;
        $weakestType = null;
        $strongestAccuracy = 0;
        $weakestAccuracy = 100;

        foreach ($types as $type) {
            $total = $type->total_attempted;
            $correct = $type->correct_count ?? 0;
            $accuracy = $total > 0 ? round(($correct / $total) * 100, 1) : 0;

            if ($total >= $this->minAttemptsThreshold) {
                if ($accuracy > $strongestAccuracy) {
                    $strongestAccuracy = $accuracy;
                    $strongestType = $type->question_type;
                }
                if ($accuracy < $weakestAccuracy) {
                    $weakestAccuracy = $accuracy;
                    $weakestType = $type->question_type;
                }
            }

            $result[] = [
                'question_type' => $type->question_type,
                'total_attempted' => (int) $total,
                'correct_answers' => (int) $correct,
                'wrong_answers' => (int) ($total - $correct),
                'accuracy_percentage' => $accuracy,
            ];
        }

        usort($result, function ($a, $b) {
            return $b['total_attempted'] - $a['total_attempted'];
        });

        return [
            'types' => $result,
            'strongest_type' => $strongestType,
            'strongest_accuracy' => $strongestAccuracy,
            'weakest_type' => $weakestType,
            'weakest_accuracy' => $weakestAccuracy,
        ];
    }

    private function generateRecommendations(int $studentId): array
    {
        $recommendations = [];
        
        $weakTopics = $this->getWeakTopics($studentId);
        foreach ($weakTopics as $topic) {
            $recommendations[] = [
                'type' => 'weak_topic',
                'message' => "Focus more on {$topic['topic_name']} ({$topic['accuracy_percentage']}% accuracy)",
                'topic_id' => $topic['topic_id'],
                'topic_name' => $topic['topic_name'],
                'accuracy' => $topic['accuracy_percentage'],
                'action' => 'Practice more questions in this topic',
            ];
        }

        $strongTopics = $this->getStrongTopics($studentId);
        foreach ($strongTopics as $topic) {
            $recommendations[] = [
                'type' => 'strong_topic',
                'message' => "You are strong in {$topic['topic_name']} ({$topic['accuracy_percentage']}% accuracy)",
                'topic_id' => $topic['topic_id'],
                'topic_name' => $topic['topic_name'],
                'accuracy' => $topic['accuracy_percentage'],
                'action' => 'Great job! Keep practicing to maintain your skills',
            ];
        }

        $typeAnalysis = $this->getQuestionTypeAnalysis($studentId);
        if ($typeAnalysis['weakest_type']) {
            $recommendations[] = [
                'type' => 'weak_question_type',
                'message' => "You struggle with {$typeAnalysis['weakest_type']} questions ({$typeAnalysis['weakest_accuracy']}% accuracy)",
                'question_type' => $typeAnalysis['weakest_type'],
                'accuracy' => $typeAnalysis['weakest_accuracy'],
                'action' => 'Practice more ' . $typeAnalysis['weakest_type'] . ' questions',
            ];
        }

        if ($typeAnalysis['strongest_type']) {
            $recommendations[] = [
                'type' => 'strong_question_type',
                'message' => "You excel at {$typeAnalysis['strongest_type']} questions ({$typeAnalysis['strongest_accuracy']}% accuracy)",
                'question_type' => $typeAnalysis['strongest_type'],
                'accuracy' => $typeAnalysis['strongest_accuracy'],
                'action' => 'Great performance! Keep it up',
            ];
        }

        return $recommendations;
    }

    public function getChallengeQuestions(?int $studentId = null, string $mode = 'weak_topics'): array
    {
        $studentId = $studentId ?? $this->studentId;
        
        $globalStats = Question::whereNotNull('topic_id')
            ->whereNotNull('question_type')
            ->where('approved', true)
            ->withCount(['studentAnswers as total_attempts' => function ($query) {
                $query->whereNotNull('is_correct');
            }])
            ->withCount(['studentAnswers as wrong_answers' => function ($query) {
                $query->where('is_correct', false);
            }])
            ->having('total_attempts', '>=', $this->globalMinAttempts)
            ->get()
            ->map(function ($question) {
                $total = $question->total_attempts ?? 0;
                $wrong = $question->wrong_answers ?? 0;
                $failureRate = $total > 0 ? round(($wrong / $total) * 100, 1) : 0;
                
                return [
                    'question_id' => $question->id,
                    'question_text' => substr($question->question_text, 0, 100),
                    'topic' => $question->topic->topic_name ?? 'Unknown',
                    'topic_id' => $question->topic_id,
                    'question_type' => $question->question_type,
                    'total_attempts' => (int) $total,
                    'wrong_answers' => (int) $wrong,
                    'failure_rate' => $failureRate,
                ];
            })
            ->sortByDesc('failure_rate')
            ->take(30)
            ->values()
            ->toArray();

        if ($mode === 'global') {
            return $globalStats;
        }

        if ($mode === 'weak_topics' && $studentId) {
            $weakTopicIds = array_column($this->getWeakTopics($studentId), 'topic_id');
            
            if (empty($weakTopicIds)) {
                return $globalStats;
            }

            return array_values(array_filter($globalStats, function ($q) use ($weakTopicIds) {
                return in_array($q['topic_id'], $weakTopicIds);
            }));
        }

        if ($mode === 'mixed' && $studentId) {
            $weakTopics = $this->getWeakTopics($studentId);
            $weakTopicIds = array_column($weakTopics, 'topic_id');
            
            $hardQuestions = array_filter($globalStats, function ($q) use ($weakTopicIds) {
                return in_array($q['topic_id'], $weakTopicIds);
            });
            
            $randomQuestions = array_filter($globalStats, function ($q) use ($weakTopicIds) {
                return !in_array($q['topic_id'], $weakTopicIds);
            });

            $challengeQuestions = array_slice($hardQuestions, 0, 10);
            $randomSlice = array_slice($randomQuestions, 0, 5);
            
            return array_values(array_merge($challengeQuestions, $randomSlice));
        }

        return $globalStats;
    }

    public function searchTopicPerformance(int $studentId, string $searchTerm): array
    {
        $topicAnalysis = $this->getTopicAnalysis($studentId);
        
        $matchingTopics = array_filter($topicAnalysis, function ($topic) use ($searchTerm) {
            return stripos($topic['topic_name'], $searchTerm) !== false;
        });

        $result = [];
        foreach ($matchingTopics as $topic) {
            $recommendation = 'average';
            if ($topic['accuracy_percentage'] < 50) {
                $recommendation = 'weak';
            } elseif ($topic['accuracy_percentage'] >= 80) {
                $recommendation = 'strong';
            }

            $result[] = [
                'topic_id' => $topic['topic_id'],
                'topic_name' => $topic['topic_name'],
                'total_attempted' => $topic['total_attempted'],
                'accuracy_percentage' => $topic['accuracy_percentage'],
                'recommendation' => $recommendation,
                'feedback' => $recommendation === 'weak' 
                    ? 'Practice more to improve your understanding'
                    : 'You are doing well!',
            ];
        }

        return $result;
    }
}
