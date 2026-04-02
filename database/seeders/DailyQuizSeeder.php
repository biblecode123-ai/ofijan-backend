<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DailyQuiz;
use App\Models\Topic;
use App\Models\User;
use App\Models\ExamCategory;
use Carbon\Carbon;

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
        $sourceTypes = ['exam', 'topic', 'new_question'];

        foreach ($topics as $topic) {
            for ($i = 0; $i < 10; $i++) {
                $randomCategory = $categories->random();
                $isPublished = rand(1, 10) > 2; // 80% chance of being published

                $quizzes[] = [
                    'category_id' => $randomCategory->id,
                    'topic_id' => $topic->id,
                    'quiz_date' => Carbon::now()->subDays($i)->setTime(12, 0, 0), // Use fixed midday to avoid DST gaps
                    'number_of_questions' => rand(5, 15),
                    'total_time' => rand(10, 30), // Time limit in minutes
                    'source_type' => $sourceTypes[array_rand($sourceTypes)],
                    'source_id' => rand(1, 20), // Mock ID
                    'is_published' => $isPublished,
                    'send_telegram' => $isPublished && rand(0, 1),
                    'telegram_sent_at' => $isPublished ? Carbon::now()->subDays($i)->setTime(10, 0, 0) : null,
                    'created_by' => $admin->id,
                    'created_at' => Carbon::now()->subDays(90)->setTime(12, 0, 0),
                    'updated_at' => Carbon::now()->subDays(90)->setTime(12, 0, 0),
                ];
            }
        }

        foreach (array_chunk($quizzes, 50) as $chunk) {
            DailyQuiz::insert($chunk);
        }
    }
}
