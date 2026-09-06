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

        // Direct lookup to bypass potential database-specific collation/encoding issues
        $category = DB::table('exam_categories')
            ->where('slug', 'grade-6')
            ->orWhere('name', 'Grade 6')
            ->first();

        $dept = DB::table('departments')
            ->where('name', 'Grade 6')
            ->where('college_id', 113)
            ->first();

        if (!$category) {
             throw new \Exception("Category 'Grade 6' not found. Available slugs: " . DB::table('exam_categories')->pluck('slug')->implode(', '));
        }
        if (!$dept) {
             throw new \Exception("Department 'Grade 6' not found for college 113. Available departments: " . DB::table('departments')->where('college_id', 113)->pluck('name')->implode(', '));
        }

        $categoryId = $category->id;
        $deptId = $dept->id;
        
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
