<?php

namespace Database\Seeders\Legacy;

use Database\Seeders\Base\LegacyBaseSeeder;

use App\Models\Exam;
use App\Models\Question;
use App\Models\ExamAttempt;
use App\Models\StudentAnswer;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SqlSelectedAnswersSeeder extends LegacyBaseSeeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. We'll store open attempts in memory to group answers by (user, exam, date_hour)
        $activeAttempts = [];

        $this->parseSqlStream('ofijancom_meeas.sql', [
            'selected_answers' => function (array $data) use (&$activeAttempts) {
                $userId = $data['user_id'];
                $examId = $data['exam_id'];
                $questionId = $data['question_id'];
                $optionId = $data['option_id'];

                if (!$examId || !$userId || !$questionId) {
                    return; // Skip invalid records
                }

                $date = Carbon::parse($data['created_at'] ?? now());
                // Grouping by user, exam, and the hour/minute of completion (synthetic session)
                $groupKey = "{$userId}_{$examId}_" . $date->format('Y-m-d_H');

                // Find or Create Attempt
                if (!isset($activeAttempts[$groupKey])) {
                    $attempt = ExamAttempt::firstOrCreate(
                        ['session_id' => 'legacy_sel_' . $groupKey],
                        [
                            'user_id' => $userId,
                            'exam_id' => $examId,
                            'status' => 'completed',
                            'start_time' => $date->copy()->subMinutes(20),
                            'end_time' => $date,
                            'created_at' => $date,
                            'updated_at' => $date,
                        ]
                    );
                    $activeAttempts[$groupKey] = $attempt->id;
                }

                $attemptId = $activeAttempts[$groupKey];

                // Create individual answer
                StudentAnswer::updateOrCreate(
                    [
                        'attempt_id' => $attemptId,
                        'question_id' => $questionId
                    ],
                    [
                        'selected_option_id' => $optionId,
                        'is_correct' => ($data['correct'] == '1' || $data['correct'] === true),
                        'answered_at' => $date,
                    ]
                );
            }
        ]);

        // 2. Finalize attempts: Recalculate scores and counts
        $this->command->info("Finalizing exam attempt scores for selected answers...");
        
        ExamAttempt::where('session_id', 'like', 'legacy_sel_%')->chunk(100, function ($attempts) {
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

        $this->command->info("Selected Answers migration completed!");
    }
}
