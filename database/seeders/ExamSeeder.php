<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Exam;
use App\Models\ExamCategory;
use App\Models\User;

class ExamSeeder extends Seeder
{
    public function run()
    {
        $categories = ExamCategory::all();
        $admin = User::where('role', 'admin')->first();
        
        if ($categories->isEmpty()) {
            $this->command->warn('No exam categories found. Please run ExamCategorySeeder first.');
            return;
        }

        if (!$admin) {
            $this->command->warn('No admin user found. Please run UserSeeder first.');
            return;
        }

        $exams = [];
        foreach ($categories as $category) {
            for ($i = 1; $i <= 3; $i++) {
                $exams[] = [
                    'exam_title' => ucfirst($category->name) . " Exam $i",
                    'category_id' => $category->id,
                    'exam_type' => ['normal', 'gaming'][rand(0, 1)],
                    'total_time' => rand(60, 180),
                    'points_per_question' => rand(1, 5),
                    'created_by' => $admin->id,
                    'created_at' => now()->subDays(rand(1, 90)),
                    'updated_at' => now()->subDays(rand(1, 90)),
                ];
            }
        }

        foreach (array_chunk($exams, 50) as $chunk) {
            Exam::insert($chunk);
        }
        
        $this->command->info('Exams seeded successfully!');
    }
}
