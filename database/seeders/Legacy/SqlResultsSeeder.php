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
        // 1. Prepare Question-to-Exam mapping for fast lookup
        $questionExamMap = DB::table('questions')->pluck('exam_id', 'id')->toArray();

        // 2. We'll store open attempts in memory to group answers by (user, exam, date_hour)
        // This is a simplified grouping strategy: results within the same hour for the same user/exam
        // are considered part of the same "attempt session".
        $activeAttempts = [];

        $this->parseSqlStream('ofijancom_meeas.sql', [
            'results' => function (array $data) use (&$activeAttempts, $questionExamMap) {
                $userId = $data['user_id'];
                $questionId = $data['question_id'];
                $examId = $questionExamMap[$questionId] ?? null;

                if (!$examId || !$userId) {
                    return; // Skip if we can't link to an exam or user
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
                    'is_correct' => (bool) ($data['answered'] == 1), // Assuming 1=Corrected/Attempted correct? No, check 'correct' field.
                    // Wait, logic: in old DB 'answered' field has the choice? 
                    // Let's re-examine: 'correct' field was varchar(255) in results table.
                    // 'answered' was int(11).
                    'is_correct' => ($data['correct'] == '1' || $data['correct'] === true),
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
