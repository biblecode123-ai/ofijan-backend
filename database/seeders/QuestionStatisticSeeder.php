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
        $exams = Exam::all();
        $questions = Question::all();

        if ($exams->isEmpty() || $questions->isEmpty()) {
            $this->command->warn('No exams or questions found. Please run ExamSeeder and QuestionSeeder first.');

            return;
        }

        // Create statistics for each question in each exam
        foreach ($exams as $exam) {
            // Get questions for this exam
            $examQuestions = $exam->examQuestions()->with('question')->get();

            foreach ($examQuestions as $examQuestion) {
                $question = $examQuestion->question;

                if (! $question) {
                    continue;
                }

                // Generate realistic statistics
                $totalAttempts = rand(50, 200);
                $correctAnswers = rand(10, $totalAttempts);
                $wrongAnswers = rand(5, $totalAttempts - $correctAnswers);
                $skippedAnswers = $totalAttempts - $correctAnswers - $wrongAnswers;

                // Ensure non-negative
                $skippedAnswers = max(0, $skippedAnswers);

                QuestionStatistic::firstOrCreate(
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
