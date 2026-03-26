<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Leaderboard;
use App\Models\Exam;
use App\Models\User;
use App\Models\DailyQuiz;
use Carbon\Carbon;

class LeaderboardSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * This seeder creates realistic leaderboard entries with:
     * - Normal distribution scores
     * - Multiple leaderboard types (daily, weekly, monthly, yearly, lifetime, exam_specific)
     * - Proper foreign key relationships
     * - Historical timestamps
     * - Tie handling
     *
     * Run with: php artisan db:seed --class=LeaderboardSeeder
     *
     * NOTE: Run migration 2026_03_26_000001_add_leaderboard_enhanced_fields first!
     */
    public function run(): void
    {
        $this->command->info('Starting LeaderboardSeeder...');

        // Get all student users
        $students = User::where('role', 'student')->where('is_active', true)->get();

        if ($students->isEmpty()) {
            $this->command->warn('No student users found. Please run UserSeeder first.');
            return;
        }

        $this->command->info("Found {$students->count()} active students.");

        // Get exams and daily quizzes
        $exams = Exam::all();
        $dailyQuizzes = DailyQuiz::all();

        $this->command->info("Found {$exams->count()} exams and {$dailyQuizzes->count()} daily quizzes.");

        // Clear existing leaderboard entries
        Leaderboard::truncate();
        $this->command->info('Cleared existing leaderboard entries.');

        $leaderboardEntries = [];

        // =============================================
        // 1. Generate Exam-specific leaderboard entries
        // =============================================
        foreach ($exams as $exam) {
            $examEntries = $this->generateExamLeaderboardEntries($students, $exam->id, 'exam_specific');
            $leaderboardEntries = array_merge($leaderboardEntries, $examEntries);
        }

        // =============================================
        // 2. Generate Daily leaderboard (last 7 days)
        // =============================================
        $dailyEntries = $this->generateTimeBasedLeaderboard($students, $dailyQuizzes, 'daily', 7);
        $leaderboardEntries = array_merge($leaderboardEntries, $dailyEntries);

        // =============================================
        // 3. Generate Weekly leaderboard (last 30 days)
        // =============================================
        $weeklyEntries = $this->generateTimeBasedLeaderboard($students, $dailyQuizzes, 'weekly', 30);
        $leaderboardEntries = array_merge($leaderboardEntries, $weeklyEntries);

        // =============================================
        // 4. Generate Monthly leaderboard (last 90 days)
        // =============================================
        $monthlyEntries = $this->generateTimeBasedLeaderboard($students, $dailyQuizzes, 'monthly', 90);
        $leaderboardEntries = array_merge($leaderboardEntries, $monthlyEntries);

        // =============================================
        // 5. Generate All-time leaderboard
        // =============================================
        $allTimeEntries = $this->generateAllTimeLeaderboard($students);
        $leaderboardEntries = array_merge($leaderboardEntries, $allTimeEntries);

        // Insert in chunks for better performance
        $chunks = array_chunk($leaderboardEntries, 100);
        foreach ($chunks as $chunk) {
            Leaderboard::insert($chunk);
        }

        $this->command->info("Created " . count($leaderboardEntries) . " leaderboard entries.");

        // Display summary
        $this->displayLeaderboardSummary();
    }

    /**
     * Generate leaderboard entries for a specific exam using normal distribution.
     */
    private function generateExamLeaderboardEntries($students, $examId, $leaderboardType): array
    {
        // Select 15-30 random students for this exam
        $numStudents = rand(15, min(30, $students->count()));
        $selectedStudents = $students->random($numStudents);

        $entries = [];

        foreach ($selectedStudents as $student) {
            // Generate score using normal distribution (mean: 65, std: 15)
            $score = $this->generateNormalDistributedScore(65, 15, 30, 100);

            // Time taken inversely related to score (better score = less time)
            $baseTime = rand(900, 3600); // 15-60 minutes
            $timeTaken = (int)($baseTime * (1 - ($score - 50) / 200));
            $timeTaken = max(300, min(5400, $timeTaken)); // 5-90 minutes

            // Calculate correct answers based on score
            $totalQuestions = 10;
            $correctAnswers = (int)round($score / 10);

            $entries[] = [
                'exam_id' => $examId,
                'quiz_id' => null,
                'student_id' => $student->id,
                'score' => $score,
                'time_taken' => $timeTaken,
                'rank' => 0, // Will be calculated later
                'leaderboard_type' => $leaderboardType,
                'mode' => 'practice',
                'correct_answers' => $correctAnswers,
                'wrong_answers' => $totalQuestions - $correctAnswers,
                'skipped_answers' => 0,
                'total_questions' => $totalQuestions,
                'accuracy_rate' => ($correctAnswers / $totalQuestions) * 100,
                'participation_count' => 1,
                'average_score' => $score,
                'created_at' => Carbon::now()->subDays(rand(1, 90)),
                'updated_at' => Carbon::now()->subDays(rand(1, 90)),
            ];
        }

        // Sort and assign ranks with tie handling
        return $this->sortAndAssignRanks($entries);
    }

    /**
     * Generate time-based leaderboard entries (daily, weekly, monthly).
     */
    private function generateTimeBasedLeaderboard($students, $quizzes, $type, $days): array
    {
        $entries = [];

        // Select 20-40 random students
        $numStudents = rand(20, min(40, $students->count()));
        $selectedStudents = $students->random($numStudents);

        foreach ($selectedStudents as $student) {
            // Generate score using normal distribution
            $meanScore = match ($type) {
                    'daily' => 70,
                    'weekly' => 65,
                    'monthly' => 60,
                    default => 65,
                };

            $score = $this->generateNormalDistributedScore($meanScore, 18, 20, 100);

            // Time taken
            $timeTaken = rand(300, 3600);

            // Quiz and questions
            $quiz = $quizzes->random();
            $totalQuestions = $quiz ? rand(5, 15) : 10;
            $correctAnswers = (int)round($score / 100 * $totalQuestions);

            $entries[] = [
                'exam_id' => null,
                'quiz_id' => $quiz ? $quiz->id : null,
                'student_id' => $student->id,
                'score' => $score,
                'time_taken' => $timeTaken,
                'rank' => 0,
                'leaderboard_type' => $type,
                'mode' => 'practice',
                'correct_answers' => $correctAnswers,
                'wrong_answers' => $totalQuestions - $correctAnswers,
                'skipped_answers' => 0,
                'total_questions' => $totalQuestions,
                'accuracy_rate' => ($correctAnswers / max(1, $totalQuestions)) * 100,
                'participation_count' => 1,
                'average_score' => $score,
                'period_start' => Carbon::now()->subDays($days)->toDateString(),
                'period_end' => Carbon::now()->toDateString(),
                'created_at' => Carbon::now()->subDays(rand(1, $days)),
                'updated_at' => Carbon::now()->subDays(rand(1, $days)),
            ];
        }

        return $this->sortAndAssignRanks($entries);
    }

    /**
     * Generate all-time leaderboard entries.
     */
    private function generateAllTimeLeaderboard($students): array
    {
        $entries = [];

        // All students participate in all-time
        $selectedStudents = $students->random(min(50, $students->count()));

        foreach ($selectedStudents as $student) {
            // All-time scores tend to be higher as they represent best performance
            $score = $this->generateNormalDistributedScore(72, 20, 25, 100);

            $timeTaken = rand(180, 3000);

            $totalQuestions = rand(5, 20);
            $correctAnswers = (int)round($score / 100 * $totalQuestions);

            $entries[] = [
                'exam_id' => null,
                'quiz_id' => null,
                'student_id' => $student->id,
                'score' => $score,
                'time_taken' => $timeTaken,
                'rank' => 0,
                'leaderboard_type' => 'lifetime',
                'mode' => 'practice',
                'correct_answers' => $correctAnswers,
                'wrong_answers' => $totalQuestions - $correctAnswers,
                'skipped_answers' => 0,
                'total_questions' => $totalQuestions,
                'accuracy_rate' => ($correctAnswers / max(1, $totalQuestions)) * 100,
                'participation_count' => 1,
                'average_score' => $score,
                'created_at' => Carbon::now()->subDays(rand(1, 365)),
                'updated_at' => Carbon::now()->subDays(rand(1, 365)),
            ];
        }

        return $this->sortAndAssignRanks($entries);
    }

    /**
     * Generate a normally distributed random number using Box-Muller transform.
     */
    private function generateNormalDistributedScore(float $mean, float $stdDev, float $min, float $max): float
    {
        $u1 = mt_rand() / mt_getrandmax();
        $u2 = mt_rand() / mt_getrandmax();

        // Box-Muller transform
        $z = sqrt(-2.0 * log($u1)) * cos(2.0 * M_PI * $u2);

        // Scale to desired distribution
        $score = $mean + ($z * $stdDev);

        // Clamp to valid range
        return round(max($min, min($max, $score)), 2);
    }

    /**
     * Sort entries by score (desc) then time (asc) and assign ranks with proper tie handling.
     */
    private function sortAndAssignRanks(array &$entries): array
    {
        // Sort: highest score first, then lowest time taken
        usort($entries, function ($a, $b) {
            if ($a['score'] == $b['score']) {
                return $a['time_taken'] <=> $b['time_taken'];
            }
            return $b['score'] <=> $a['score'];
        });

        // Assign ranks with tie handling
        $rank = 1;
        $prevScore = null;
        $prevTime = null;
        $position = 0;

        foreach ($entries as &$entry) {
            $position++;

            // Check for tie (same score and time)
            if ($prevScore !== null &&
            $entry['score'] == $prevScore &&
            $entry['time_taken'] == $prevTime) {
                // Same as previous - use same rank
                $entry['rank'] = $rank;
            }
            else {
                // New rank
                $rank = $position;
                $entry['rank'] = $rank;
            }

            $prevScore = $entry['score'];
            $prevTime = $entry['time_taken'];
        }

        return $entries;
    }

    /**
     * Display a summary of the generated leaderboard data.
     */
    private function displayLeaderboardSummary(): void
    {
        $this->command->info('\nLeaderboard Summary:');
        $this->command->info('------------------');

        $types = ['daily', 'weekly', 'monthly', 'yearly', 'lifetime', 'exam_specific'];

        foreach ($types as $type) {
            $count = Leaderboard::where('leaderboard_type', $type)->count();
            $avgScore = Leaderboard::where('leaderboard_type', $type)->avg('score');
            $topScore = Leaderboard::where('leaderboard_type', $type)->max('score');

            $this->command->info(sprintf(
                "  %-15s: %3d entries | Avg: %6.2f | Top: %6.2f",
                ucfirst($type),
                $count,
                $avgScore ?? 0,
                $topScore ?? 0
            ));
        }

        $this->command->info('\nTop 5 Performers (Lifetime):');
        $topPerformers = Leaderboard::where('leaderboard_type', 'lifetime')
            ->orderBy('score', 'desc')
            ->orderBy('time_taken', 'asc')
            ->limit(5)
            ->get();

        foreach ($topPerformers as $index => $performer) {
            $student = User::find($performer->student_id);
            $this->command->info(sprintf(
                "  #%d: %s - Score: %.2f (Time: %d seconds)",
                $index + 1,
                $student ? $student->name : 'Unknown',
                $performer->score,
                $performer->time_taken
            ));
        }
    }
}
