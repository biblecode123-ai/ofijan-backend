<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Grade6AradaAmharicExamSeeder extends Seeder
{
    public function run(): void
    {
        $examTitle = 'አራዲ ክፍሇ ከተማ የ6ኛ ክፍል አማርኛ የ2018 ዓ.ም ሞዳል ፇተና';
        $categoryName = 'Grade 6';
        $deptName = 'Grade 6';
        $courseName = 'Amharic';

        $categoryId = DB::table('exam_categories')->where('name', $categoryName)->value('id');
        $deptId = DB::table('departments')->where('name', $deptName)->value('id');
        
        $courseId = DB::table('courses')->where('name', $courseName)->value('id');
        if (!$courseId) {
            $courseId = DB::table('courses')->insertGetId([
                'name' => $courseName,
                'code' => 'AMH6',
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
            'description' => 'አራዲ ክፍሇ ከተማ ትምህርት ጽ/ቤት የ2018 ዓ.ም የ6ኛ ክፍል አማርኛ የመጀመሪያው መንፇቅ አመት ሞዳል ፇተና',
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
