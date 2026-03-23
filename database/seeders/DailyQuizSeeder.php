<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DailyQuiz;
use App\Models\Topic;
use App\Models\User;
use App\Models\ExamCategory;

class DailyQuizSeeder extends Seeder
{
    public function run()
    {
        $topics = Topic::all();
        $categories = ExamCategory::all();
        $admin = User::where('role', 'admin')->first();
        
        if ($topics->isEmpty()) {
            $this->command->warn('No topics found. Please run TopicSeeder first.');
            return;
        }

        if (!$admin) {
            $this->command->warn('No admin user found. Please run UserSeeder first.');
            return;
        }

        if ($categories->isEmpty()) {
            $this->command->warn('No categories found. Please run ExamCategorySeeder first.');
            return;
        }

        $quizzes = [];
        foreach ($topics as $topic) {
            for ($i = 0; $i < 10; $i++) {
                $randomCategory = $categories->random();
                $quizzes[] = [
                    'category_id' => $randomCategory->id,
                    'topic_id' => $topic->id,
                    'quiz_date' => now()->subDays($i), // One quiz per day for last 10 days
                    'number_of_questions' => rand(10, 20),
                    'created_by' => $admin->id,
                    'created_at' => now()->subDays(90),
                    'updated_at' => now()->subDays(90),
                ];
            }
        }

        foreach (array_chunk($quizzes, 50) as $chunk) {
            DailyQuiz::insert($chunk);
        }
    }
}
