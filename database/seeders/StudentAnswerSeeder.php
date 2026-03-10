<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\StudentAnswer;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\ExamAttempt;
use App\Models\User;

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
        $students = User::where('role', 'student')->get();
        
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

        // Create student answers
        $answers = [];
        foreach ($students as $studentIndex => $student) {
            foreach ($questions as $questionIndex => $question) {
                // Get attempt for this student
                $attempt = $examAttempts->where('student_id', $student->id)->first();
                
                if (!$attempt) {
                    continue;
                }

                $isCorrect = rand(0, 1) == 1;
                $correctOption = $question->options->where('is_correct', true)->first();
                $wrongOptions = $question->options->where('is_correct', false);
                
                $selectedOption = $isCorrect ? 
                    ($correctOption ? $correctOption->option_text : null) :
                    ($wrongOptions->isNotEmpty() ? $wrongOptions->random()->option_text : null);

                $answers[] = [
                    'attempt_id' => $attempt->id,
                    'question_id' => $question->id,
                    'selected_option' => $selectedOption,
                    'is_correct' => $isCorrect,
                    'points' => rand(1, 5),
                    'answered_at' => now()->subMinutes(rand(1, 1440)),
                ];
            }
        }

        // Insert answers in batches
        foreach (array_chunk($answers, 100) as $chunk) {
            StudentAnswer::insert($chunk);
        }
    }
}
