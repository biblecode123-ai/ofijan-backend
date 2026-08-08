<?php

namespace App\Services;

use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\ExamCategory;
use App\Models\ExamQuestion;
use App\Models\Leaderboard;
use App\Models\StudentAnswer;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class QuizLeaderboardService
{
    public const QUIZ_CATEGORY_SLUGS = ['daily-quiz', 'weekly-quiz', 'monthly-quiz', 'quiz'];

    public function isQuizCategory(string $slug): bool
    {
        return in_array($slug, self::QUIZ_CATEGORY_SLUGS);
    }

    public function getWeightedPoints(int $examId, int $questionId): int
    {
        $examQuestion = ExamQuestion::where('exam_id', $examId)
            ->where('question_id', $questionId)
            ->first();

        return $examQuestion?->points ?? 1;
    }

    public function calculateWeightedScore(ExamAttempt $attempt): array
    {
        $exam = $attempt->exam;
        if (!$exam) {
            return ['total_points' => 0, 'earned_points' => 0, 'correct_count' => 0];
        }

        $isQuiz = $exam->category && $this->isQuizCategory($exam->category->slug);

        $answers = StudentAnswer::where('attempt_id', $attempt->id)->get();
        $totalPoints = 0;
        $earnedPoints = 0;
        $correctCount = 0;

        foreach ($answers as $answer) {
            if ($isQuiz) {
                $weight = $this->getWeightedPoints($exam->id, $answer->question_id);
                $totalPoints += $weight;
                if ($answer->is_correct) {
                    $earnedPoints += $weight;
                    $correctCount++;
                }
            } else {
                $totalPoints += $answer->question->points ?? 1;
                if ($answer->is_correct) {
                    $earnedPoints += $answer->question->points ?? 1;
                    $correctCount++;
                }
            }
        }

        $score = $totalPoints > 0 ? ($earnedPoints / $totalPoints) * 100 : 0;

        return [
            'total_points' => $totalPoints,
            'earned_points' => $earnedPoints,
            'correct_count' => $correctCount,
            'score' => round($score, 2),
        ];
    }

    public function updateLeaderboardForAttempt(ExamAttempt $attempt): void
    {
        $exam = $attempt->exam;
        if (!$exam || !$exam->category) {
            return;
        }

        if (!$this->isQuizCategory($exam->category->slug)) {
            return;
        }

        $result = $this->calculateWeightedScore($attempt);
        $category = $exam->category;

        $this->updateCategoryLeaderboard($category, $attempt->user_id, $result, $attempt->id);
        $this->updateTimeBasedLeaderboards($category, $attempt->user_id, $result);
    }

    private function updateCategoryLeaderboard(ExamCategory $category, int $userId, array $result, int $attemptId): void
    {
        $user = User::find($userId);
        if (!$user) {
            return;
        }

        $existing = Leaderboard::where('category_id', $category->id)
            ->where('student_id', $userId)
            ->first();

        if ($existing) {
            $existing->score = $result['score'];
            $existing->correct_answers = $result['correct_count'];
            $existing->total_points = $result['earned_points'];
            $existing->participation_count = $existing->participation_count + 1;
            $existing->save();
        } else {
            Leaderboard::create([
                'category_id' => $category->id,
                'student_id' => $userId,
                'score' => $result['score'],
                'correct_answers' => $result['correct_count'],
                'total_points' => $result['earned_points'],
                'participation_count' => 1,
                'leaderboard_type' => 'lifetime',
                'mode' => 'quiz',
            ]);
        }

        $this->recalculateRanks($category->id, 'lifetime');
    }

    private function updateTimeBasedLeaderboards(ExamCategory $category, int $userId, array $result): void
    {
        $periods = [
            'daily' => Carbon::now()->startOfDay(),
            'weekly' => Carbon::now()->startOfWeek(),
            'monthly' => Carbon::now()->startOfMonth(),
        ];

        foreach ($periods as $type => $startDate) {
            $entry = Leaderboard::where('category_id', $category->id)
                ->where('student_id', $userId)
                ->where('leaderboard_type', $type)
                ->first();

            if ($entry) {
                $newPoints = $entry->total_points + $result['earned_points'];
                $newScore = ($entry->score + $result['score']) / 2;
                $entry->update([
                    'score' => round($newScore, 2),
                    'total_points' => $newPoints,
                    'correct_answers' => $entry->correct_answers + $result['correct_count'],
                    'participation_count' => $entry->participation_count + 1,
                    'period_start' => $startDate,
                ]);
            } else {
                Leaderboard::create([
                    'category_id' => $category->id,
                    'student_id' => $userId,
                    'score' => $result['score'],
                    'total_points' => $result['earned_points'],
                    'correct_answers' => $result['correct_count'],
                    'participation_count' => 1,
                    'leaderboard_type' => $type,
                    'mode' => 'quiz',
                    'period_start' => $startDate,
                ]);
            }

            $this->recalculateRanks($category->id, $type);
        }
    }

    private function recalculateRanks(int $categoryId, string $type): void
    {
        $entries = Leaderboard::where('category_id', $categoryId)
            ->where('leaderboard_type', $type)
            ->orderByDesc('total_points')
            ->get();

        // Dense ranking: ties share a rank; every row (including tied ones)
        // is persisted so stale ranks never survive a recalculation.
        $rank = 1;
        $prevPoints = null;

        foreach ($entries as $entry) {
            if ($prevPoints !== null && $entry->total_points < $prevPoints) {
                $rank++;
            }
            $entry->rank = $rank;
            $entry->save();
            $prevPoints = $entry->total_points;
        }
    }

    public function getCategoryLeaderboard(ExamCategory $category, string $type = 'lifetime', int $limit = 50): Collection
    {
        return Leaderboard::where('category_id', $category->id)
            ->where('leaderboard_type', $type)
            ->with('student:id,name,email')
            ->orderBy('rank')
            ->limit($limit)
            ->get()
            ->map(fn($entry) => [
                'rank' => $entry->rank,
                'student_id' => $entry->student_id,
                'student_name' => $entry->student->name ?? 'Unknown',
                'total_points' => $entry->total_points,
                'score' => $entry->score,
                'correct_answers' => $entry->correct_answers,
                'participation_count' => $entry->participation_count,
            ]);
    }

    public function getStudentRank(ExamCategory $category, int $studentId, string $type = 'lifetime'): ?array
    {
        $entry = Leaderboard::where('category_id', $category->id)
            ->where('student_id', $studentId)
            ->where('leaderboard_type', $type)
            ->first();

        if (!$entry) {
            return null;
        }

        return [
            'rank' => $entry->rank,
            'total_points' => $entry->total_points,
            'score' => $entry->score,
            'correct_answers' => $entry->correct_answers,
            'participation_count' => $entry->participation_count,
        ];
    }
}
