<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Leaderboard;
use App\Models\Exam;
use App\Models\User;
use App\Models\DailyQuiz;
use App\Models\DailyQuizAnswer;
use Carbon\Carbon;

class LeaderboardSeeder extends Seeder
{
    const POINTS_PER_QUIZ = 10;
    const BONUS_POINTS_PER_CORRECT = 1;
    const BONUS_POINTS_PERFECT_SCORE = 5;

    public function run(): void
    {
        $this->command->info('Starting LeaderboardSeeder...');

        $students = User::where('role', 'student')
            ->where('is_active', true)
            ->where('is_premium', true)
            ->get();

        if ($students->isEmpty()) {
            $this->command->warn('No premium student users found.');
            return;
        }

        $this->command->info("Found {$students->count()} active premium students.");

        $dailyQuizzes = DailyQuiz::where('is_published', true)->get();

        if ($dailyQuizzes->isEmpty()) {
            $this->command->warn('No published daily quizzes found.');
            return;
        }

        $this->command->info("Found {$dailyQuizzes->count()} published daily quizzes.");

        Leaderboard::truncate();
        $this->command->info('Cleared existing leaderboard entries.');

        $this->generateDailyQuizAnswers($students, $dailyQuizzes);
        $this->generateDailyQuizLeaderboards($students, $dailyQuizzes);
        $this->generateLifetimeLeaderboard($students);

        $this->displayLeaderboardSummary();
    }

    private function generateDailyQuizAnswers($students, $dailyQuizzes): void
    {
        $this->command->info('Generating daily quiz answers...');

        $answerCount = 0;
        $quizArray = $dailyQuizzes->toArray();
        $totalQuizzes = count($quizArray);

        foreach ($students as $student) {
            $numQuizzes = rand(3, min(10, $totalQuizzes));
            $randomIndices = array_rand($quizArray, $numQuizzes);

            foreach ((array)$randomIndices as $index) {
                $quiz = new DailyQuiz($quizArray[$index]);
                $this->createDailyQuizAnswersForStudent($student, $quiz);
                $answerCount++;
            }
        }

        $this->command->info("Created daily quiz answers for {$answerCount} entries.");
    }

    private function createDailyQuizAnswersForStudent(User $student, DailyQuiz $quiz): void
    {
        $questions = \App\Models\DailyQuizQuestion::where('daily_quiz_id', $quiz->id)->get();

        if ($questions->isEmpty()) {
            return;
        }

        $totalQuestions = $questions->count();
        $correctCount = rand(3, $totalQuestions);
        $wrongCount = $totalQuestions - $correctCount;
        $score = ($correctCount / $totalQuestions) * 100;

        $correctIndices = array_rand(array_fill(0, $totalQuestions, true), $correctCount);
        if (!is_array($correctIndices)) {
            $correctIndices = [$correctIndices];
        }

        foreach ($questions as $index => $question) {
            $isCorrect = in_array($index, $correctIndices);

            \App\Models\DailyQuizAnswer::create([
                'daily_quiz_id' => $quiz->id,
                'student_id' => $student->id,
                'question_id' => $question->question_id,
                'selected_option' => 'Option ' . rand(1, 4),
                'selected_option_id' => null,
                'is_correct' => $isCorrect,
                'points' => $isCorrect ? self::BONUS_POINTS_PER_CORRECT : 0,
                'answered_at' => Carbon::now()->subMinutes(rand(1, 30)),
            ]);
        }
    }

    private function generateDailyQuizLeaderboards($students, $dailyQuizzes): void
    {
        $periods = [
            'daily' => 1,
            'weekly' => 7,
            'monthly' => 30,
        ];

        foreach ($periods as $type => $days) {
            $startDate = Carbon::now()->subDays($days);

            $quizAnswers = DailyQuizAnswer::whereHas('quiz', function ($q) use ($startDate) {
                $q->where('quiz_date', '>=', $startDate);
            })->get();

            $studentPoints = [];

            foreach ($quizAnswers as $answer) {
                if (!isset($studentPoints[$answer->student_id])) {
                    $studentPoints[$answer->student_id] = 0;
                }

                $studentPoints[$answer->student_id] += self::POINTS_PER_QUIZ;

                if ($answer->is_correct) {
                    $studentPoints[$answer->student_id] += self::BONUS_POINTS_PER_CORRECT;
                }
            }

            $studentIds = array_keys($studentPoints);
            $eligibleStudents = $students->whereIn('id', $studentIds);

            if ($eligibleStudents->isEmpty()) {
                continue;
            }

            $entries = [];

            foreach ($eligibleStudents as $student) {
                $totalPoints = $studentPoints[$student->id] ?? 0;
                $participationCount = $quizAnswers->where('student_id', $student->id)->groupBy('daily_quiz_id')->count();

                $correctCount = $quizAnswers->where('student_id', $student->id)->where('is_correct', true)->count();
                $totalQuestions = $quizAnswers->where('student_id', $student->id)->count();
                $accuracyRate = $totalQuestions > 0 ? ($correctCount / $totalQuestions) * 100 : 0;

                $avgScore = $totalQuestions > 0 ? ($correctCount / $totalQuestions) * 100 : 0;

                $entries[] = [
                    'exam_id' => null,
                    'quiz_id' => null,
                    'student_id' => $student->id,
                    'score' => round($avgScore, 2),
                    'total_points' => $totalPoints,
                    'points_earned' => $totalPoints,
                    'time_taken' => rand(300, 1800),
                    'rank' => 0,
                    'leaderboard_type' => $type,
                    'mode' => 'daily_quiz',
                    'correct_answers' => $correctCount,
                    'wrong_answers' => $totalQuestions - $correctCount,
                    'skipped_answers' => 0,
                    'total_questions' => $totalQuestions,
                    'accuracy_rate' => round($accuracyRate, 2),
                    'participation_count' => $participationCount,
                    'average_score' => round($avgScore, 2),
                    'period_start' => $startDate->toDateString(),
                    'period_end' => Carbon::now()->toDateString(),
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ];
            }

            $entries = $this->sortByPointsAndAssignRanks($entries);

            foreach (array_chunk($entries, 100) as $chunk) {
                Leaderboard::insert($chunk);
            }

            $this->command->info("Created " . count($entries) . " {$type} leaderboard entries.");
        }
    }

    private function generateLifetimeLeaderboard($students): void
    {
        $allQuizAnswers = DailyQuizAnswer::all();

        $studentPoints = [];

        foreach ($allQuizAnswers as $answer) {
            if (!isset($studentPoints[$answer->student_id])) {
                $studentPoints[$answer->student_id] = 0;
            }

            $studentPoints[$answer->student_id] += self::POINTS_PER_QUIZ;

            if ($answer->is_correct) {
                $studentPoints[$answer->student_id] += self::BONUS_POINTS_PER_CORRECT;
            }
        }

        $studentIds = array_keys($studentPoints);
        $eligibleStudents = $students->whereIn('id', $studentIds);

        if ($eligibleStudents->isEmpty()) {
            return;
        }

        $entries = [];

        foreach ($eligibleStudents as $student) {
            $totalPoints = $studentPoints[$student->id] ?? 0;
            $participationCount = $allQuizAnswers->where('student_id', $student->id)->groupBy('daily_quiz_id')->count();

            $correctCount = $allQuizAnswers->where('student_id', $student->id)->where('is_correct', true)->count();
            $totalQuestions = $allQuizAnswers->where('student_id', $student->id)->count();
            $accuracyRate = $totalQuestions > 0 ? ($correctCount / $totalQuestions) * 100 : 0;
            $avgScore = $totalQuestions > 0 ? ($correctCount / $totalQuestions) * 100 : 0;

            $entries[] = [
                'exam_id' => null,
                'quiz_id' => null,
                'student_id' => $student->id,
                'score' => round($avgScore, 2),
                'total_points' => $totalPoints,
                'points_earned' => $totalPoints,
                'time_taken' => rand(300, 1800),
                'rank' => 0,
                'leaderboard_type' => 'lifetime',
                'mode' => 'daily_quiz',
                'correct_answers' => $correctCount,
                'wrong_answers' => $totalQuestions - $correctCount,
                'skipped_answers' => 0,
                'total_questions' => $totalQuestions,
                'accuracy_rate' => round($accuracyRate, 2),
                'participation_count' => $participationCount,
                'average_score' => round($avgScore, 2),
                'period_start' => null,
                'period_end' => null,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];
        }

        $entries = $this->sortByPointsAndAssignRanks($entries);

        foreach (array_chunk($entries, 100) as $chunk) {
            Leaderboard::insert($chunk);
        }

        $this->command->info("Created " . count($entries) . " lifetime leaderboard entries.");
    }

    private function sortByPointsAndAssignRanks(array &$entries): array
    {
        usort($entries, function ($a, $b) {
            return $b['total_points'] <=> $a['total_points'];
        });

        $rank = 1;
        $prevPoints = null;
        $position = 0;

        foreach ($entries as &$entry) {
            $position++;

            if ($prevPoints !== null && $entry['total_points'] == $prevPoints) {
                $entry['rank'] = $rank;
            } else {
                $rank = $position;
                $entry['rank'] = $rank;
            }

            $prevPoints = $entry['total_points'];
        }

        return $entries;
    }

    private function displayLeaderboardSummary(): void
    {
        $this->command->info('\nLeaderboard Summary:');
        $this->command->info('------------------');

        $types = ['daily', 'weekly', 'monthly', 'lifetime'];

        foreach ($types as $type) {
            $count = Leaderboard::where('leaderboard_type', $type)->count();
            $totalPoints = Leaderboard::where('leaderboard_type', $type)->sum('total_points');
            $topPoints = Leaderboard::where('leaderboard_type', $type)->max('total_points');

            $this->command->info(sprintf(
                "  %-15s: %3d entries | Total Points: %6d | Top Points: %6d",
                ucfirst($type),
                $count,
                $totalPoints ?? 0,
                $topPoints ?? 0
            ));
        }

        $this->command->info('\nTop 5 Performers (Lifetime):');
        $topPerformers = Leaderboard::where('leaderboard_type', 'lifetime')
            ->orderBy('rank')
            ->limit(5)
            ->get();

        foreach ($topPerformers as $performer) {
            $student = User::find($performer->student_id);
            $this->command->info(sprintf(
                "  #%d: %s (Points: %d, Quizzes: %d)",
                $performer->rank,
                $student?->name ?? 'Unknown',
                $performer->total_points,
                $performer->participation_count
            ));
        }
    }
}