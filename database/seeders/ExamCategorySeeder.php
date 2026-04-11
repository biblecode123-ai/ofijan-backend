<?php

namespace Database\Seeders;

use App\Models\ExamCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExamCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $categories = [
            ['name' => 'Grade 6 Exam', 'slug' => 'grade-6-exam', 'description' => 'Grade 6 national examination'],
            ['name' => 'Grade 8 Exam', 'slug' => 'grade-8-exam', 'description' => 'Grade 8 examination'],
            ['name' => 'Grade 12 Exam', 'slug' => 'grade-12-exam', 'description' => 'Grade 12 secondary education examination'],
            ['name' => 'Coc Exam', 'slug' => 'coc-exam', 'description' => 'Certificate of Competency examination'],
            ['name' => 'Exit Exam', 'slug' => 'exit-exam', 'description' => 'Exit examination'],
            ['name' => 'Mock Exam', 'slug' => 'mock', 'description' => 'Mock examination for practice'],
            ['name' => 'Exit Model Exam', 'slug' => 'exit-model-exam', 'description' => 'Exit model examination'],
            ['name' => 'GAT', 'slug' => 'gat', 'description' => 'General Aptitude Test'],
            ['name' => 'Job Question', 'slug' => 'job-question', 'description' => 'Job recruitment questions'],
            ['name' => 'Daily Quiz', 'slug' => 'daily-quiz', 'description' => 'Daily quiz and challenge exams'],
            ['name' => 'Weekly Quiz', 'slug' => 'weekly-quiz', 'description' => 'Weekly quiz competitions'],
            ['name' => 'Monthly Quiz', 'slug' => 'monthly-quiz', 'description' => 'Monthly quiz competitions'],
            ['name' => 'Gaming Mode', 'slug' => 'gaming', 'description' => 'Competitive gaming exams'],
            ['name' => 'Real Exam', 'slug' => 'real-exam', 'description' => 'Formal password-protected examinations'],
        ];

        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        ExamCategory::truncate();
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        
        foreach ($categories as $category) {
            ExamCategory::create($category);
        }
    }
}