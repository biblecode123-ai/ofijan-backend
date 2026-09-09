<?php

namespace Database\Seeders;

use App\Models\Exam;
use App\Models\ExamCategory;
use Illuminate\Database\Seeder;

class CivilEngineering2013ExamSeeder extends Seeder
{
    public function run(): void
    {
        $category = ExamCategory::firstOrCreate(['name' => 'Civil Engineering']);
        Exam::updateOrCreate(
            ['title' => 'Civil Engineering 2013 - ISRO'],
            [
                'exam_category_id' => $category->id,
                'total_time' => 120,
                'is_active' => true,
            ]
        );
    }
}
