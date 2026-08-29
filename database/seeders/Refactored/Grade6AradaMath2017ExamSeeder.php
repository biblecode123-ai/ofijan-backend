<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Grade6AradaMath2017ExamSeeder extends Seeder
{
    public function run(): void
    {
        $examTitle = 'አራዳ ክፍለ ከተማ የ6ኛ ክፍል ሂሳብ ሞዴል ፈተና (ጥር 2017)';
        $categoryName = 'Grade 6';
        $deptName = 'Grade 6';
        $courseName = 'Mathematics';

        $categoryId = DB::table('exam_categories')->where('name', $categoryName)->value('id');
        $deptId = DB::table('departments')->where('name', $deptName)->value('id');
        
        $courseId = DB::table('courses')->where('name', $courseName)->value('id');
        if (!$courseId) {
            $courseId = DB::table('courses')->insertGetId([
                'name' => $courseName,
                'code' => 'MATH6A',
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $existing = DB::table('exams')->where('exam_title', $examTitle)->first();
        if ($existing) {
            $this->command->info("Exam '$examTitle' already exists. Skipping.");
            return;
        }

        DB::table('exams')->insert([
            'exam_title' => $examTitle,
            'description' => 'አራዳ ክፍለ ከተማ አስተዳደር ትምህርት ፅ/ቤት የ6ኛ ክፍል የሂሳብ ሞዴል ፈተና (ጥር 2017 ዓ.ም / 2025 E.C.)',
            'category_id' => $categoryId,
            'department_id' => $deptId,
            'course_id' => $courseId,
            'total_time' => 60,
            'passing_percentage' => 50,
            'created_by' => 1,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->command->info("Created exam: $examTitle");
    }
}
