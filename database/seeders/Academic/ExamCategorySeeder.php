<?php

namespace Database\Seeders\Academic;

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
            ['name' => 'Grade 6', 'slug' => 'grade-6', 'description' => 'Grade 6 national exam preparation'],
            ['name' => 'Grade 8', 'slug' => 'grade-8', 'description' => 'Grade 8 national exam preparation'],
            ['name' => 'Grade 12 Natural', 'slug' => 'grade-12-natural', 'description' => 'Grade 12 Natural Science'],
            ['name' => 'Grade 12 Social', 'slug' => 'grade-12-social', 'description' => 'Grade 12 Social Science'],
            ['name' => 'COC', 'slug' => 'coc', 'description' => 'Certificate of Competence'],
            ['name' => 'Exit Exam', 'slug' => 'exit-exam', 'description' => 'University Exit Exam'],
            ['name' => 'Real Exam', 'slug' => 'real-exam', 'description' => 'Main exam category for certification tests'],
            ['name' => 'Quiz', 'slug' => 'quiz', 'description' => 'Quiz category for practice'],
            ['name' => 'Job Exam', 'slug' => 'job-exam', 'description' => 'Job recruitment exam'],
            ['name' => 'GAT', 'slug' => 'gat', 'description' => 'Graduate Admission Test'],
        ];

        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        ExamCategory::truncate();
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        foreach ($categories as $category) {
            ExamCategory::updateOrCreate(
                ['slug' => $category['slug']],
                [
                    'name' => $category['name'], 
                    'description' => $category['description']
                ]
            );
        }
    }
}
