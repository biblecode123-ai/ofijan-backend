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
            ['name' => 'Grade 6', 'slug' => 'grade-6'],
            ['name' => 'Grade 8', 'slug' => 'grade-8'],
            ['name' => 'Grade 12-social', 'slug' => 'grade-12'],
            ['name' => 'Grade 12-natural', 'slug' => 'grade-12'],
            ['name' => 'COC', 'slug' => 'coc'],
            ['name' => 'Exit Exam', 'slug' => 'exit-exam'],
            ['name' => 'Job Exam', 'slug' => 'job-exam'],
            ['name' => 'GAT', 'slug' => 'gat'],
            ['name' => 'Real Exam', 'slug' => 'real-exam', 'description' => 'Main exam category for certification tests'],
            ['name' => 'Quiz', 'slug' => 'quiz', 'description' => 'Quiz category for practice'],
        ];

        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        ExamCategory::truncate();
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        foreach ($categories as $category) {
            ExamCategory::updateOrCreate(
                ['slug' => $category['slug']],
                ['name' => $category['name'], 'description' => $category['name'] . ' category']
            );
        }
    }
}
