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
            ['name' => 'real-exam', 'slug' => 'real-exam', 'description' => 'Main exam category for certification tests'],
            ['name' => 'Quiz', 'slug' => 'quiz', 'description' => 'Quiz category for practice'],
        ];

        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        ExamCategory::truncate();
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        foreach ($categories as $category) {
            ExamCategory::create($category);
        }
    }
}
