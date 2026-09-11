<?php

namespace Database\Seeders;

use App\Models\Exam;
use App\Models\ExamCategory;
use Illuminate\Database\Seeder;

class CivilEngineeringModelExitExamSeeder extends Seeder
{
    public function run(): void
    {
        $category = ExamCategory::firstOrCreate(
            ['name' => 'Civil Engineering'],
            [
                'slug' => 'civil-engineering',
                'description' => 'Civil Engineering Category'
            ]
        );
        Exam::updateOrCreate(
            ['title' => 'Civil Engineering Model Exit Exam 2 June 2023'],
            [
                'exam_category_id' => $category->id,
                'total_time' => 120, // Assuming 120 minutes
                'is_active' => true,
            ]
        );
    }
}
