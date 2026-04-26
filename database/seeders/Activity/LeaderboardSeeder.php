<?php

namespace Database\Seeders\Activity;

use App\Models\ExamAttempt;
use App\Models\Leaderboard;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class LeaderboardSeeder extends Seeder
{
    const POINTS_PER_EXAM = 10;

    const BONUS_POINTS_PERFECT_SCORE = 5;

    public function run(): void
    {
        $this->command->info('Starting LeaderboardSeeder...');

        $students = User::whereHas('role', fn ($q) => $q->where('slug', 'student'))
            ->where('is_active', true)
            ->get();

        if ($students->isEmpty()) {
            $this->command->warn('No active student users found.');

            return;
        }

        $this->command->info("Found {$students->count()} active students.");

        $examAttempts = ExamAttempt::whereIn('user_id', $students->pluck('id'))->get();

        if ($examAttempts->isEmpty()) {
            $this->command->warn('No exam attempts found.');

            return;
        }

        $this->command->info("Found {$examAttempts->count()} exam attempts.");

        Leaderboard::truncate();
        $this->command->info('Cleared existing leaderboard entries.');

        $this->generateExamLeaderboards($students, $examAttempts);
        $this->generateLifetimeLeaderboard($students);

        $this->displayLeaderboardSummary();
    }

    private function generateExamLeaderboards($students, $examAttempts): void
    {
        $periods = [
            'daily' => 1,
            'weekly' => 7,
            'monthly' => 30,
        ];

        foreach ($periods as $type => $days) {
            $startDate = Carbon::now()->subDays($days);

            $filteredAttempts = $examAttempts->where('created_at', '>=', $startDate);

            $studentPoints = [];

            foreach ($filteredAttempts as $attempt) {
                if (! isset($studentPoints[$attempt->user_id])) {
                    $studentPoints[$attempt->user_id] = 0;
                }

                $studentPoints[$attempt->user_id] += self::POINTS_PER_EXAM;

                if ($attempt->score >= 90) {
                    $studentPoints[$attempt->user_id] += self::BONUS_POINTS_PERFECT_SCORE;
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
                $participationCount = $filteredAttempts->where('user_id', $student->id)->count();

                $correctCount = $filteredAttempts->where('user_id', $student->id)->where('is_passed', true)->count();
                $totalQuestions = $filteredAttempts->where('user_id', $student->id)->sum('total_questions');
                $accuracyRate = $totalQuestions > 0 ? ($correctCount / $totalQuestions) * 100 : 0;
                $avgScore = $filteredAttempts->where('user_id', $student->id)->avg('score') ?? 0;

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
                    'mode' => 'exam',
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

            $this->command->info('Created '.count($entries)." {$type} leaderboard entries.");
        }
    }

    private function generateLifetimeLeaderboard($students): void
    {
        $allAttempts = ExamAttempt::whereIn('user_id', $students->pluck('id'))->get();

        $studentPoints = [];

        foreach ($allAttempts as $attempt) {
            if (! isset($studentPoints[$attempt->user_id])) {
                $studentPoints[$attempt->user_id] = 0;
            }

            $studentPoints[$attempt->user_id] += self::POINTS_PER_EXAM;

            if ($attempt->score >= 90) {
                $studentPoints[$attempt->user_id] += self::BONUS_POINTS_PERFECT_SCORE;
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
            $participationCount = $allAttempts->where('user_id', $student->id)->count();

            $correctCount = $allAttempts->where('user_id', $student->id)->where('is_passed', true)->count();
            $totalQuestions = $allAttempts->where('user_id', $student->id)->sum('total_questions');
            $accuracyRate = $totalQuestions > 0 ? ($correctCount / $totalQuestions) * 100 : 0;
            $avgScore = $allAttempts->where('user_id', $student->id)->avg('score') ?? 0;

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
                'mode' => 'exam',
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

        $this->command->info('Created '.count($entries).' lifetime leaderboard entries.');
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
                '  %-15s: %3d entries | Total Points: %6d | Top Points: %6d',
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
                '  #%d: %s (Points: %d, Exams: %d)',
                $performer->rank,
                $student?->name ?? 'Unknown',
                $performer->total_points,
                $performer->participation_count
            ));
        }
    }
}
