<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Leaderboard;
use App\Models\Exam;
use App\Models\User;
use App\Models\DailyQuiz;
use App\Models\ExamAttempt;
use Carbon\Carbon;

class LeaderboardSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * This seeder creates realistic leaderboard entries following the proper workflow:
     * 1. Filter premium users only (non-premium users can't participate in quizzes/leaderboard)
     * 2. Ensure quizzes exist (create if needed)
     * 3. Ensure users have attempted the quiz exam before adding to leaderboard
     * 4. Generate leaderboard entries with proper relationships
     *
     * Run with: php artisan db:seed --class=LeaderboardSeeder
     *
     * NOTE: Run migration 2026_03_26_000001_add_leaderboard_enhanced_fields first!
     */
    public function run(): void
    {
        $this->command->info('Starting LeaderboardSeeder...');

        // =============================================
        // STEP 1: Get only premium students
        // =============================================
        $students = User::where('role', 'student')
            ->where('is_active', true)
            ->where('is_premium', true)
            ->get();

        if ($students->isEmpty()) {
            $this->command->warn('No premium student users found. Please run UserSeeder and ensure users have premium status.');
            return;
        }

        $this->command->info("Found {$students->count()} active premium students.");

        // =============================================
        // STEP 2: Ensure quizzes exist
        // =============================================
        $dailyQuizzes = DailyQuiz::all();

        if ($dailyQuizzes->isEmpty()) {
            $this->command->warn('No daily quizzes found. Please run DailyQuizSeeder first.');
            // Still proceed with exam-specific leaderboards
        } else {
            $this->command->info("Found {$dailyQuizzes->count()} daily quizzes.");
        }

        // Get exams
        $exams = Exam::all();
        $this->command->info("Found {$exams->count()} exams.");

        // =============================================
        // STEP 3: Ensure exam attempts exist for students
        // =============================================
        $this->ensureExamAttemptsExist($students, $exams, $dailyQuizzes);

        // Clear existing leaderboard entries
        Leaderboard::truncate();
        $this->command->info('Cleared existing leaderboard entries.');

        $leaderboardEntries = [];

        // =============================================
        // 4. Generate Exam-specific leaderboard entries
        // =============================================
        foreach ($exams as $exam) {
            $examEntries = $this->generateExamLeaderboardEntries($students, $exam->id, 'exam_specific');
            $leaderboardEntries = array_merge($leaderboardEntries, $examEntries);
        }

        // =============================================
        // 5. Generate Daily leaderboard (last 7 days)
        // =============================================
        if ($dailyQuizzes->isNotEmpty()) {
            $dailyEntries = $this->generateTimeBasedLeaderboard($students, $dailyQuizzes, 'daily', 7);
            $leaderboardEntries = array_merge($leaderboardEntries, $dailyEntries);
        }

        // =============================================
        // 6. Generate Weekly leaderboard (last 30 days)
        // =============================================
        if ($dailyQuizzes->isNotEmpty()) {
            $weeklyEntries = $this->generateTimeBasedLeaderboard($students, $dailyQuizzes, 'weekly', 30);
            $leaderboardEntries = array_merge($leaderboardEntries, $weeklyEntries);
        }

        // =============================================
        // 7. Generate Monthly leaderboard (last 90 days)
        // =============================================
        if ($dailyQuizzes->isNotEmpty()) {
            $monthlyEntries = $this->generateTimeBasedLeaderboard($students, $dailyQuizzes, 'monthly', 90);
            $leaderboardEntries = array_merge($leaderboardEntries, $monthlyEntries);
        }

        // =============================================
        // 8. Generate Yearly leaderboard (last 365 days)
        // =============================================
        if ($dailyQuizzes->isNotEmpty()) {
            $yearlyEntries = $this->generateTimeBasedLeaderboard($students, $dailyQuizzes, 'yearly', 365);
            $leaderboardEntries = array_merge($leaderboardEntries, $yearlyEntries);
        }

        // =============================================
        // 9. Generate Lifetime leaderboard (all time)
        // =============================================
        $lifetimeEntries = $this->generateAllTimeLeaderboard($students);
        $leaderboardEntries = array_merge($leaderboardEntries, $lifetimeEntries);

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
     * Ensure students have attempted exams before appearing on leaderboard.
     * This follows the proper workflow where a user must attempt a quiz before being ranked.
     */
    private function ensureExamAttemptsExist($students, $exams, $dailyQuizzes): void
    {
        $this->command->info('Ensuring students have exam attempts...');

        if ($exams->isEmpty()) {
            $this->command->warn('No exams found. Skipping exam attempt creation.');
            return;
        }

        $attemptCount = 0;

        // Create attempts for each student with exams
        foreach ($students as $student) {
            // Random number of attempts (1-5 per student)
            $numAttempts = rand(1, 5);

            for ($i = 0; $i < $numAttempts; $i++) {
                // Only create attempts for actual exams (exam_id cannot be null)
                $exam = $exams->random();
                $this->createExamAttempt($student, $exam);
                $attemptCount++;
            }
        }

        $this->command->info("Created {$attemptCount} exam attempts for leaderboard participants.");
    }

    /**
     * Create an exam attempt for a student.
     */
    private function createExamAttempt(User $student, ?Exam $exam): ExamAttempt
    {
        $score = rand(30, 100);
        $totalQuestions = $exam ? $exam->questions_count ?? 10 : rand(5, 15);
        $correctAnswers = (int)round($score / 100 * $totalQuestions);
        $timeTaken = rand(300, 3600);
        $startTime = Carbon::now()->subMinutes($timeTaken / 60);
        $endTime = Carbon::now();

        // Resolve exam_mode_id — fall back to 'study' (id=1) if exam_modes table is empty
        $modeId = \App\Models\ExamMode::where('name', 'study')->value('id') ?? 1;

        return ExamAttempt::create([
            'student_id'      => $student->id,
            'exam_id'         => $exam?->id,
            'exam_mode_id'    => $modeId,
            'score'           => $score,
            'total_questions' => $totalQuestions,
            'correct_answers' => $correctAnswers,
            'wrong_answers'   => $totalQuestions - $correctAnswers,
            'time_taken'      => $timeTaken,
            'status'          => 'completed',
            'start_time'      => $startTime,
            'end_time'        => $endTime,
            'created_at'      => Carbon::now()->subDays(rand(0, 90)),
        ]);
    }


    /**
     * Generate leaderboard entries for a specific exam using normal distribution.
     * Only includes students who have attempted the exam.
     */
    private function generateExamLeaderboardEntries($students, $examId, $leaderboardType): array
    {
        // Get students who have attempted this specific exam
        $attemptedStudentIds = ExamAttempt::where('exam_id', $examId)
            ->distinct()
            ->pluck('student_id')
            ->toArray();

        // Filter to only students who attempted this exam
        $eligibleStudents = $students->filter(function ($student) use ($attemptedStudentIds) {
            return in_array($student->id, $attemptedStudentIds);
        });

        if ($eligibleStudents->isEmpty()) {
            return [];
        }

        // Select 15-30 random students from those who attempted
        $numStudents = min(rand(15, 30), $eligibleStudents->count());
        $selectedStudents = $eligibleStudents->random($numStudents);

        $entries = [];

        foreach ($selectedStudents as $student) {
            // Get actual attempt data for this student and exam
            $attempt = ExamAttempt::where('exam_id', $examId)
                ->where('student_id', $student->id)
                ->orderBy('score', 'desc')
                ->first();

            if (!$attempt) {
                continue;
            }

            $entries[] = [
                'exam_id' => $examId,
                'quiz_id' => null,
                'student_id' => $student->id,
                'score' => $attempt->score ?? 0,
                'time_taken' => $attempt->time_taken ?? rand(300, 3600),
                'rank' => 0,
                'leaderboard_type' => $leaderboardType,
                'mode' => 'practice',
                'correct_answers' => $attempt->correct_answers ?? 0,
                'wrong_answers' => $attempt->wrong_answers ?? ($attempt->total_questions - $attempt->correct_answers) ?? 0,
                'skipped_answers' => 0,
                'total_questions' => $attempt->total_questions ?? 10,
                'accuracy_rate' => ($attempt->correct_answers ?? 0) / max(1, $attempt->total_questions ?? 1) * 100,
                'participation_count' => 1,
                'average_score' => $attempt->score ?? 0,
                'period_start' => null,
                'period_end' => null,
                'created_at' => $attempt->created_at ?? Carbon::now(),
                'updated_at' => $attempt->updated_at ?? Carbon::now(),
            ];
        }

        return $this->sortAndAssignRanks($entries);
    }

    /**
     * Generate time-based leaderboard entries (daily, weekly, monthly).
     * Only includes students who have attempted quizzes in that period.
     */
    private function generateTimeBasedLeaderboard($students, $quizzes, $type, $days): array
    {
        $entries = [];

        // Get student IDs who have attempted quizzes in the given period
        $startDate = Carbon::now()->subDays($days);
        $attemptedStudentIds = ExamAttempt::where('exam_id', '!=', null)
            ->where('created_at', '>=', $startDate)
            ->distinct()
            ->pluck('student_id')
            ->toArray();

        // Filter to only students who attempted quizzes in this period
        $eligibleStudents = $students->filter(function ($student) use ($attemptedStudentIds) {
            return in_array($student->id, $attemptedStudentIds);
        });

        if ($eligibleStudents->isEmpty()) {
            return [];
        }

        // Select 20-40 random students
        $numStudents = min(rand(20, 40), $eligibleStudents->count());
        $selectedStudents = $eligibleStudents->random($numStudents);

        foreach ($selectedStudents as $student) {
            // Get the best attempt for this student in the given period
            $attempt = ExamAttempt::where('student_id', $student->id)
                ->where('exam_id', '!=', null)
                ->where('created_at', '>=', $startDate)
                ->orderBy('score', 'desc')
                ->first();

            if (!$attempt) {
                continue;
            }

            $entries[] = [
                'exam_id' => null,
                'quiz_id' => null,
                'student_id' => $student->id,
                'score' => $attempt->score ?? 0,
                'time_taken' => $attempt->time_taken ?? rand(300, 3600),
                'rank' => 0,
                'leaderboard_type' => $type,
                'mode' => 'practice',
                'correct_answers' => $attempt->correct_answers ?? 0,
                'wrong_answers' => $attempt->wrong_answers ?? 0,
                'skipped_answers' => 0,
                'total_questions' => $attempt->total_questions ?? 10,
                'accuracy_rate' => ($attempt->correct_answers ?? 0) / max(1, $attempt->total_questions ?? 1) * 100,
                'participation_count' => 1,
                'average_score' => $attempt->score ?? 0,
                'period_start' => Carbon::now()->subDays($days)->toDateString(),
                'period_end' => Carbon::now()->toDateString(),
                'created_at' => $attempt->created_at ?? Carbon::now(),
                'updated_at' => $attempt->updated_at ?? Carbon::now(),
            ];
        }

        return $this->sortAndAssignRanks($entries);
    }

    /**
     * Generate lifetime leaderboard entries.
     * Only includes students who have any exam attempts.
     */
    private function generateAllTimeLeaderboard($students): array
    {
        $entries = [];

        // Get all student IDs who have any attempts
        $attemptedStudentIds = ExamAttempt::distinct()
            ->pluck('student_id')
            ->toArray();

        // Filter to only students who have attempted
        $eligibleStudents = $students->filter(function ($student) use ($attemptedStudentIds) {
            return in_array($student->id, $attemptedStudentIds);
        });

        if ($eligibleStudents->isEmpty()) {
            return [];
        }

        // All eligible students participate in lifetime
        $selectedStudents = $eligibleStudents->random(min(50, $eligibleStudents->count()));

        foreach ($selectedStudents as $student) {
            // Get the best score across all attempts
            $bestAttempt = ExamAttempt::where('student_id', $student->id)
                ->orderBy('score', 'desc')
                ->first();

            if (!$bestAttempt) {
                continue;
            }

            // Calculate lifetime stats
            $allAttempts = ExamAttempt::where('student_id', $student->id)->get();
            $participationCount = $allAttempts->count();
            $avgScore = $allAttempts->avg('score');

            $entries[] = [
                'exam_id' => null,
                'quiz_id' => null,
                'student_id' => $student->id,
                'score' => $bestAttempt->score ?? 0,
                'time_taken' => $bestAttempt->time_taken ?? rand(300, 3600),
                'rank' => 0,
                'leaderboard_type' => 'lifetime',
                'mode' => 'practice',
                'correct_answers' => $bestAttempt->correct_answers ?? 0,
                'wrong_answers' => $bestAttempt->wrong_answers ?? 0,
                'skipped_answers' => 0,
                'total_questions' => $bestAttempt->total_questions ?? 10,
                'accuracy_rate' => ($bestAttempt->correct_answers ?? 0) / max(1, $bestAttempt->total_questions ?? 1) * 100,
                'participation_count' => $participationCount,
                'average_score' => round($avgScore ?? 0, 2),
                'period_start' => null,
                'period_end' => null,
                'created_at' => $bestAttempt->created_at ?? Carbon::now(),
                'updated_at' => $bestAttempt->updated_at ?? Carbon::now(),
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
            ->orderBy('rank')
            ->limit(5)
            ->get();

        foreach ($topPerformers as $performer) {
            $student = User::find($performer->student_id);
            $this->command->info(sprintf(
                "  #%d: %s (Score: %.2f, Attempts: %d)",
                $performer->rank,
                $student?->name ?? 'Unknown',
                $performer->score,
                $performer->participation_count
            ));
        }
    }
}
