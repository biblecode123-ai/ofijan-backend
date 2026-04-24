<?php

namespace Database\Seeders;

use App\Models\ExamAttempt;
use App\Models\Question;
use App\Models\StudentAnswer;
use App\Models\User;
use Illuminate\Database\Seeder;

class StudentAnswerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Get students
        $students = User::whereHas('role', fn ($q) => $q->where('slug', 'student'))->get();

        if ($students->isEmpty()) {
            $this->command->warn('No student users found. Please run UserSeeder first.');

            return;
        }

        // Get exam attempts
        $examAttempts = ExamAttempt::all();

        if ($examAttempts->isEmpty()) {
            $this->command->warn('No exam attempts found. Please run ExamAttemptSeeder first.');

            return;
        }

        // Get questions with options
        $questions = Question::whereHas('options')->get();

        if ($questions->isEmpty()) {
            $this->command->warn('No questions with options found. Please run QuestionSeeder and QuestionOptionSeeder first.');

            return;
        }

        // Create student answers by iterating over attempts
        foreach ($examAttempts as $attempt) {
            // Get questions for this specific exam
            $examQuestions = Question::where('exam_id', $attempt->exam_id)->whereHas('options')->get();
            
            if ($examQuestions->isEmpty()) {
                continue;
            }

            $answers = [];
            foreach ($examQuestions as $question) {
                $isCorrect = rand(0, 1) == 1;
                $options = $question->options;
                $correctOption = $options->where('is_correct', true)->first();
                $wrongOptions = $options->where('is_correct', false);

                $selectedOption = $isCorrect ?
                    ($correctOption ? $correctOption->option_text : null) :
                    ($wrongOptions->isNotEmpty() ? $wrongOptions->random()->option_text : null);

                $answers[] = [
                    'attempt_id' => $attempt->id,
                    'question_id' => $question->id,
                    'selected_option' => $selectedOption,
                    'is_correct' => $isCorrect,
                    'points' => $question->points ?? 1,
                    'answered_at' => (clone $attempt->start_time)->addMinutes(rand(1, 30)),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            // Insert answers for this attempt in batches
            foreach (array_chunk($answers, 100) as $chunk) {
                StudentAnswer::insert($chunk);
            }
        }
    }
}
