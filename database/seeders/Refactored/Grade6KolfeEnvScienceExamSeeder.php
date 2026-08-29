<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Grade6KolfeEnvScienceExamSeeder extends Seeder
{
    public function run(): void
    {
        $examTitle = 'ኮልፌ ቀራንዮ ክፍለ ከተማ የ6ኛ ክፍል አካባቢ ሳይንስ ሞዴል ፈተና (ጥር 2017)';
        $categoryName = 'Grade 6';
        $deptName = 'Grade 6';
        $courseName = 'Environmental Science';

        $categoryId = DB::table('exam_categories')->whereRaw('LOWER(TRIM(slug)) = ?', ['grade-6'])->value('id');
        $deptId = DB::table('departments')->whereRaw('LOWER(TRIM(name)) LIKE ?', ['%grade 6%'])->where('college_id', 113)->value('id');
        
        if (!$categoryId) {
             throw new \Exception("Category 'Grade 6' not found. Existing: " . DB::table('exam_categories')->pluck('name')->implode(', '));
        }
        if (!$deptId) {
             throw new \Exception("Department 'Grade 6' not found for college 113. Existing: " . DB::table('departments')->where('college_id', 113)->pluck('name')->implode(', '));
        }
        
        $courseId = DB::table('courses')->where('name', $courseName)->value('id');
        if (!$courseId) {
            $courseId = DB::table('courses')->insertGetId([
                'name' => $courseName,
                'code' => 'ENV6K',
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        DB::table('exams')->updateOrInsert(
            ['exam_title' => $examTitle],
            [
                'description' => 'በኮልፌ ቀራንዮ ክፍለ ከተማ አስተዳደር ትምህርት ጽ/ቤት የተዘጋጀ የስድስተኛ ክፍል የአንደኛ ሴሚስተር አካባቢ ሳይንስ ሞደል ፈተና (ጥር 2017 ዓ/ም)',
                'category_id' => $categoryId,
                'department_id' => $deptId,
                'course_id' => $courseId,
                'total_time' => 50,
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
