<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Grade6AradaEnglishCleanExamSeeder extends Seeder
{
    public function run(): void
    {
        $examTitle = 'አራዳ ክፍለ ከተማ የ6ኛ ክፍል እንግሊዝኛ ሞዴል ፈተና (ንጹህ ስሪት)';
        $categoryName = 'Grade 6';
        $deptName = 'Grade 6';
        $courseName = 'English';

        $categoryId = DB::table('exam_categories')->whereRaw('LOWER(slug) = ?', ['grade-6'])->value('id');
        $deptId = DB::table('departments')->whereRaw('LOWER(name) LIKE ?', ['%grade 6%'])->where('college_id', 113)->value('id');
        
        if (!$categoryId) {
             throw new \Exception("Category 'Grade 6' (slug: grade-6) not found.");
        }
        if (!$deptId) {
             throw new \Exception("Department 'Grade 6' not found for college 113.");
        }
        
        $courseId = DB::table('courses')->where('name', $courseName)->value('id');
        if (!$courseId) {
            $courseId = DB::table('courses')->insertGetId([
                'name' => $courseName,
                'code' => 'ENG6C',
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        DB::table('exams')->updateOrInsert(
            ['exam_title' => $examTitle],
            [
                'description' => 'Grade 6 English Model Examination - Clean Question List (40 Questions)',
                'category_id' => $categoryId,
                'department_id' => $deptId,
                'course_id' => $courseId,
                'total_time' => 60,
                'passing_percentage' => 50,
                'created_by' => 1,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        $this->command->info("Created exam: $examTitle");
    }
}
