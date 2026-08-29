<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Grade6AradaAmharic2017ExamSeeder extends Seeder
{
    public function run(): void
    {
        $examTitle = 'አራዳ ክፍለ ከተማ የ6ኛ ክፍል አማርኛ ሞዴል ፈተና (ጥር 2017)';
        $categoryName = 'Grade 6';
        $deptName = 'Grade 6';
        $courseName = 'Amharic';

        $categoryId = DB::table('exam_categories')->where('name', $categoryName)->value('id');
        $deptId = DB::table('departments')->where('name', $deptName)->where('college_id', 113)->value('id');
        
        if (!$categoryId) {
             throw new \Exception("Category '$categoryName' not found.");
        }
        if (!$deptId) {
             throw new \Exception("Department '$deptName' not found.");
        }
        
        $courseId = DB::table('courses')->where('name', $courseName)->value('id');
        if (!$courseId) {
            $courseId = DB::table('courses')->insertGetId([
                'name' => $courseName,
                'code' => 'AMH6A',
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
            'description' => 'በአራዳ ክፍሇ ከተማ አስተዳደር ትምህርት ጽ/ቤት የ6ተኛ ክፍሌ አማርኛ ሞዴሌ ፇተና (ጥር 2017 ዓ.ም)',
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
