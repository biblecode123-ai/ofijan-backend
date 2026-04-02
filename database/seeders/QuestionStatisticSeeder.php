<?php

namespace Database\Seeders;

use App\Models\Exam;
use App\Models\Question;
use App\Models\QuestionStatistic;
use Illuminate\Database\Seeder;

class QuestionStatisticSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $exams = Exam::with('examQuestions')->get();

        if ($exams->isEmpty()) {
            $this->command->warn('No exams found. Please run ExamSeeder first.');
            return;
        }

        foreach ($exams as $exam) {
            foreach ($exam->examQuestions as $examQuestion) {
                // Verify the question exists in the questions table
                $question = Question::find($examQuestion->question_id);

                if (! $question) {
                    continue;
                }

                // Generate realistic statistics
                $totalAttempts = rand(20, 100);
                $correctAnswers = rand(5, $totalAttempts);
                $wrongAnswers = rand(0, $totalAttempts - $correctAnswers);
                $skippedAnswers = $totalAttempts - $correctAnswers - $wrongAnswers;

                QuestionStatistic::updateOrCreate(
                    [
                        'exam_id' => $exam->id,
                        'question_id' => $question->id,
                    ],
                    [
                        'total_attempts' => $totalAttempts,
                        'correct_answers' => $correctAnswers,
                        'wrong_answers' => $wrongAnswers,
                        'skipped_answers' => $skippedAnswers,
                        'difficulty_index' => $totalAttempts > 0 ? round($correctAnswers / $totalAttempts, 4) : 0,
                    ]
                );
            }
        }

        $this->command->info('Question statistics seeded successfully!');
    }
}
