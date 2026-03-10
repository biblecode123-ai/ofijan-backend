<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ExamCategory;

class ExamCategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['name' => 'Mathematics', 'description' => 'Mathematical reasoning, algebra, calculus, and statistics'],
            ['name' => 'Science', 'description' => 'Physics, chemistry, biology, and natural sciences'],
            ['name' => 'Computer Science', 'description' => 'Programming, algorithms, and computer systems'],
            ['name' => 'Languages', 'description' => 'English, literature, and communication skills'],
            ['name' => 'History', 'description' => 'World history, geography, and social sciences'],
            ['name' => 'General Knowledge', 'description' => 'Mixed topics and general aptitude'],
        ];

        foreach ($categories as $category) {
            ExamCategory::create($category);
        }
    }
}
