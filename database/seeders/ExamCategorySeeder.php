<?php

namespace Database\Seeders;

use App\Models\ExamCategory;
use Illuminate\Database\Seeder;

class ExamCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $categories = [
            ['name' => 'Grade 6 Exam', 'slug' => 'grade-6-exam', 'description' => 'Grade 6 national examination'],
            ['name' => 'Grade 8 Model Exam', 'slug' => 'grade-8-model-exam', 'description' => 'Grade 8 model examination'],
            ['name' => 'Grade 8 Ministry Exam', 'slug' => 'grade-8-ministry-exam', 'description' => 'Grade 8 ministry examination'],
            ['name' => 'Grade 12 Model Exam', 'slug' => 'grade-12-model-exam', 'description' => 'Grade 12 model examination'],
            ['name' => 'GRADE 12 EUEE', 'slug' => 'grade-12-euee', 'description' => 'Ethiopian University Entrance Examination'],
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

        foreach ($categories as $category) {
            ExamCategory::updateOrCreate(['slug' => $category['slug']], $category);
        }
    }
}
