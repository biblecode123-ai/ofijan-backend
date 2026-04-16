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
            ['name' => 'real-exam', 'slug' => 'real-exam', 'description' => 'Main exam category for certification tests'],
            ['name' => 'daily-quiz', 'slug' => 'daily-quiz', 'description' => 'Daily quiz category for practice'],
            ['name' => 'science', 'slug' => 'science', 'description' => 'Science subjects and topics'],
            ['name' => 'mathematics', 'slug' => 'mathematics', 'description' => 'Math topics and problem solving'],
            ['name' => 'grade8-exam', 'slug' => 'grade8-exam', 'description' => 'Grade 8 national exam preparation'],
            ['name' => 'grade10-exam', 'slug' => 'grade10-exam', 'description' => 'Grade 10 national exam preparation'],
            ['name' => 'grade12-exam', 'slug' => 'grade12-exam', 'description' => 'Grade 12 national exam preparation'],
            ['name' => 'exit-exam', 'slug' => 'exit-exam', 'description' => 'Exit exam for course completion'],
            ['name' => 'english', 'slug' => 'english', 'description' => 'English language and literature'],
            ['name' => 'general-knowledge', 'slug' => 'general-knowledge', 'description' => 'General knowledge and current affairs'],
        ];

        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        ExamCategory::truncate();
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        
        foreach ($categories as $category) {
            ExamCategory::create($category);
        }
    }
}