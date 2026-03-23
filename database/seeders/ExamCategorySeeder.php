<?php

namespace Database\Seeders;

use App\Models\ExamCategory;
use Illuminate\Database\Seeder;

class ExamCategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['name' => 'Grade 6 Exam', 'description' => 'Grade 6 national examination'],
            ['name' => 'Grade 8 Model Exam', 'description' => 'Grade 8 model examination'],
            ['name' => 'Grade 8 Ministry Exam', 'description' => 'Grade 8 ministry examination'],
            ['name' => 'Grade 12 Model Exam', 'description' => 'Grade 12 model examination'],
            ['name' => 'GRADE 12 EUEE', 'description' => 'Ethiopian University Entrance Examination'],
            ['name' => 'Coc Exam', 'description' => 'Certificate of Competency examination'],
            ['name' => 'Exit Exam', 'description' => 'Exit examination'],
            ['name' => 'Mock Exam', 'description' => 'Mock examination for practice'],
            ['name' => 'Exit Model Exam', 'description' => 'Exit model examination'],
            ['name' => 'GAT', 'description' => 'General Aptitude Test'],
            ['name' => 'Job Question', 'description' => 'Job recruitment questions'],
            ['name' => 'Quiz', 'description' => 'Daily quiz and challenge exams'],
        ];

        foreach ($categories as $category) {
            ExamCategory::create($category);
        }
    }
}
