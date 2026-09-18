<?php

namespace Database\Seeders\Legacy;

use Database\Seeders\Base\LegacyBaseSeeder;

use App\Models\Exam;
use App\Models\Question;
use App\Models\ExamAttempt;
use App\Models\StudentAnswer;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SqlResultsSeeder extends LegacyBaseSeeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Prepare maps for fast lookup
        $questionExamMap = DB::table('questions')->pluck('exam_id', 'id')->toArray();
        $userIds = DB::table('users')->pluck('id')->flip()->toArray();
        $examIds = DB::table('exams')->pluck('id')->flip()->toArray();

        // 2. We'll store open attempts in memory to group answers by (user, exam, date_hour)
        $activeAttempts = [];

        $this->parseSqlStream('ofijancom_meeas.sql', [
            'results' => function (array $data) use (&$activeAttempts, $questionExamMap, $userIds, $examIds) {
                $userId = $data['user_id'] ?? null;
                $questionId = $data['question_id'] ?? null;
                $examId = $questionExamMap[$questionId] ?? null;

                if (!$examId || !$userId || !isset($userIds[$userId]) || !isset($examIds[$examId])) {
                    return; // Skip if we can't link to a valid exam or user
                }

                $date = Carbon::parse($data['date'] ?? $data['created_at'] ?? now());
                $groupKey = "{$userId}_{$examId}_" . $date->format('Y-m-d_H');

                // Find or Create Attempt
                if (!isset($activeAttempts[$groupKey])) {
                    $attempt = ExamAttempt::create([
                        'user_id' => $userId,
                        'exam_id' => $examId,
                        'status' => 'completed',
                        'start_time' => $date,
                        'end_time' => $date->copy()->addMinutes(20), // Synthetic duration
                        'session_id' => 'legacy_' . $groupKey,
                        'created_at' => $date,
                        'updated_at' => $date,
                    ]);
                    $activeAttempts[$groupKey] = $attempt->id;
                }

                $attemptId = $activeAttempts[$groupKey];

                // Create individual answer
                StudentAnswer::create([
                    'attempt_id' => $attemptId,
                    'question_id' => $questionId,
                    'is_correct' => ($data['correct'] == '1' || ($data['correct'] ?? false) === true),
                    'answered_at' => $date,
                ]);
            }
        ]);

        // 3. Finalize attempts: Recalculate scores and counts
        $this->command->info("Finalizing exam attempt scores...");
        
        ExamAttempt::where('session_id', 'like', 'legacy_%')->chunk(100, function ($attempts) {
            foreach ($attempts as $attempt) {
                $correct = $attempt->studentAnswers()->where('is_correct', true)->count();
                $total = $attempt->studentAnswers()->count();
                
                $attempt->update([
                    'correct_answers' => $correct,
                    'total_questions' => $total,
                    'wrong_answers' => $total - $correct,
                    'score' => $total > 0 ? ($correct / $total) * 100 : 0,
                ]);
            }
        });

        $this->command->info("Results migration completed!");
    }
}
