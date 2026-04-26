<?php

namespace Database\Seeders\Activity;

use App\Models\Exam;
use App\Models\QuestionStat;
use Illuminate\Database\Seeder;

class QuestionStatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $exams = Exam::with('questions')->get();

        if ($exams->isEmpty()) {
            $this->command->warn('No exams found. Please run ExamSeeder first.');

            return;
        }

        foreach ($exams as $exam) {
            foreach ($exam->questions as $question) {
                // Generate realistic statistics
                $totalAttempts = rand(20, 100);
                $correctAnswers = rand(5, $totalAttempts);
                $wrongAnswers = rand(0, $totalAttempts - $correctAnswers);
                $skippedAnswers = $totalAttempts - $correctAnswers - $wrongAnswers;
                $averageScore = $totalAttempts > 0 ? ($correctAnswers / $totalAttempts) * 100 : 0;

                QuestionStat::updateOrCreate(
                    [
                        'exam_id' => $exam->id,
                        'question_id' => $question->id,
                    ],
                    [
                        'total_attempts' => $totalAttempts,
                        'correct_answers' => $correctAnswers,
                        'wrong_answers' => $wrongAnswers,
                        'skipped_answers' => $skippedAnswers,
                        'average_score' => $averageScore,
                        'unique_users_count' => rand(10, $totalAttempts),
                        'difficulty_index' => $totalAttempts > 0 ? round($correctAnswers / $totalAttempts, 4) : 0,
                    ]
                );
            }
        }

        $this->command->info('Question statistics seeded successfully!');
    }
}
