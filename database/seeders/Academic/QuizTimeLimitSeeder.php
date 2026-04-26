<?php

namespace Database\Seeders\Academic;

use App\Models\ExamCategory;
use Illuminate\Database\Seeder;

class QuizTimeLimitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $quizCategories = [
            [
                'slug' => 'daily-quiz',
                'time_limit_minutes' => 30,
                'has_countdown' => true,
                'countdown_type' => 'daily',
            ],
            [
                'slug' => 'weekly-quiz',
                'time_limit_minutes' => 45,
                'has_countdown' => true,
                'countdown_type' => 'weekly',
            ],
            [
                'slug' => 'monthly-quiz',
                'time_limit_minutes' => 60,
                'has_countdown' => true,
                'countdown_type' => 'monthly',
            ],
        ];

        foreach ($quizCategories as $data) {
            $category = ExamCategory::where('slug', $data['slug'])->first();
            if ($category) {
                $category->update([
                    'time_limit_minutes' => $data['time_limit_minutes'],
                    'has_countdown' => $data['has_countdown'],
                    'countdown_type' => $data['countdown_type'],
                ]);
                
                $this->command->info("Updated time limits for {$category->name} category");
            }
        }
    }
}
