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
                    'exam_title'  => ucfirst($category->name) . " Exam $i",
                    'category_id' => $category->id,
                    'total_time'  => rand(60, 180),
                    'created_by'  => $admin->id,
                    'is_active'   => true,
                    'is_premium'  => $category->slug === 'daily-quiz' || $category->slug === 'weekly-quiz' || $category->slug === 'monthly-quiz',
                    'created_at'  => now()->subDays(rand(1, 90)),
                    'updated_at'  => now()->subDays(rand(1, 90)),
                ];
            }
        }

        foreach (array_chunk($exams, 50) as $chunk) {
            Exam::insert($chunk);
        }

        // Link students to exams in user_exams pivot
        $students = User::where('role', 'student')->get();
        $allExams = Exam::all();
        $admin = User::where('role', 'admin')->first();

        if ($students->isNotEmpty() && $allExams->isNotEmpty()) {
            foreach ($students as $student) {
                foreach ($allExams as $exam) {
                    $exists = \DB::table('user_exams')
                        ->where('user_id', $student->id)
                        ->where('exam_id', $exam->id)
                        ->exists();
                    
                    if (!$exists) {
                        \DB::table('user_exams')->insert([
                            'user_id' => $student->id,
                            'exam_id' => $exam->id,
                            'assigned_by' => $admin->id ?? 1,
                            'is_active' => true,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            }
        }
        
        $this->command->info('Exams seeded successfully!');
    }
}
