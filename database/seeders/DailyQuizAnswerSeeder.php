<?php

namespace Database\Seeders;

use App\Models\DailyQuiz;
use App\Models\DailyQuizAnswer;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\User;
use Illuminate\Database\Seeder;

class DailyQuizAnswerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Creates sample daily quiz answers for testing.
     *
     * @return void
     */
    public function run()
    {
        // Get existing quizzes, users, questions and options
        $quizzes = DailyQuiz::all();
        $students = User::where('role', 'student')->get();

        if ($quizzes->isEmpty() || $students->isEmpty()) {
            $this->command->warn('No quizzes or students found. Please run Quiz and User seeders first.');

            return;
        }

        // Sample answers data
        $answersData = [
            [
                'points' => 10,
                'is_correct' => true,
            ],
            [
                'points' => 0,
                'is_correct' => false,
            ],
            [
                'points' => 5,
                'is_correct' => true,
            ],
            [
                'points' => 10,
                'is_correct' => true,
            ],
            [
                'points' => 0,
                'is_correct' => false,
            ],
        ];

        foreach ($quizzes as $quiz) {
            // Get questions for this quiz through the dailyQuizQuestions relationship
            $dailyQuizQuestions = $quiz->dailyQuizQuestions()->get();
            
            // Get the actual questions from the daily quiz questions
            $questions = $dailyQuizQuestions->map(function ($dailyQuizQuestion) {
                return $dailyQuizQuestion->question;
            })->filter();

            if ($questions->isEmpty()) {
                continue;
            }

            // Create answers for each student
            foreach ($students->take(5) as $student) {
                foreach ($questions->take(3) as $question) {
                    // Get options for this question
                    $options = QuestionOption::where('question_id', $question->id)->get();

                    $answerData = $answersData[array_rand($answersData)];

                    // Select a random option if available
                    $selectedOption = null;
                    $selectedOptionId = null;

                    if ($options->isNotEmpty()) {
                        $selectedOptionObj = $options->random();
                        $selectedOption = $selectedOptionObj->option_text;
                        $selectedOptionId = $selectedOptionObj->id;
                    }

                    DailyQuizAnswer::create([
                        'daily_quiz_id' => $quiz->id,
                        'student_id' => $student->id,
                        'question_id' => $question->id,
                        'selected_option' => $selectedOption,
                        'selected_option_id' => $selectedOptionId,
                        'is_correct' => $answerData['is_correct'],
                        'points' => $answerData['points'],
                        'answered_at' => now()->subMinutes(rand(1, 120)),
                    ]);
                }
            }
        }

        $this->command->info('Daily quiz answers seeded successfully!');
    }
}
