<?php

namespace Database\Seeders\System;

use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\ExamCategory;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\User;
use App\Models\UserExamAttempt;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class QuizSystemSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Quiz System...');

        // Create single Quiz category
        $quizCategory = ExamCategory::updateOrCreate(
            ['slug' => 'quiz'],
            [
                'name' => 'Quiz',
                'description' => 'Quiz competitions with 24-minute time limit',
            ]
        );
        $this->command->info('  ✓ Quiz category created');

        // Get users
        $users = User::whereHas('role', fn ($q) => $q->where('slug', 'student'))->take(20)->get();
        $admin = User::whereHas('role', fn ($q) => $q->where('slug', 'admin'))->first();

        // Create quizzes in Quiz category only
        for ($i = 0; $i < 5; $i++) {
            $date = Carbon::now()->subDays($i);
            $title = 'Quiz - '.$date->format('M d');
            Exam::updateOrCreate(
                ['category_id' => $quizCategory->id, 'exam_title' => $title],
                [
                    'total_time' => 1440,
                    'created_by' => $admin?->id ?? 1,
                    'is_active' => true,
                    'is_premium' => true,
                ]
            );
        }
        $this->command->info('  ✓ Quizzes created');

        // Create questions
        $quizzes = Exam::where('is_premium', true)->get();
        foreach ($quizzes as $quiz) {
            if ($quiz->questions()->count() >= 10) {
                continue;
            }
            for ($i = 0; $i < 10; $i++) {
                $q = Question::create([
                    'topic_id' => 1,
                    'question_text' => 'Question '.($i + 1),
                    'question_type' => 'multiple_choice',
                    'created_by' => $quiz->created_by,
                    'approved' => true,
                ]);

                // Link to exam via direct property (One-to-Many relationship)
                $q->update([
                    'exam_id' => $quiz->id,
                    'order_number' => $i + 1,
                    'points' => 1,
                ]);

                for ($j = 0; $j < 4; $j++) {
                    QuestionOption::create([
                        'question_id' => $q->id,
                        'option_text' => 'Option '.($j + 1),
                        'is_correct' => $j === 0,
                    ]);
                }
            }
        }
        $this->command->info('  ✓ Questions created');

        // Create attempts
        foreach ($quizzes->take(3) as $quiz) {
            foreach ($users->take(10) as $user) {
                if (rand(0, 1)) {
                    UserExamAttempt::updateOrCreate(
                        ['user_id' => $user->id, 'exam_id' => $quiz->id],
                        [
                            'attempted_at' => now()->subDays(rand(1, 5)),
                            'completed' => true,
                            'completed_at' => now()->subDays(rand(1, 5)),
                        ]
                    );
                    ExamAttempt::create([
                        'user_id' => $user->id,
                        'exam_id' => $quiz->id,
                        'score' => rand(60, 100),
                        'status' => 'completed',
                    ]);
                }
            }
        }
        $this->command->info('  ✓ Quiz attempts created');
        $this->command->info('Quiz System Seeding Complete!');
    }
}
