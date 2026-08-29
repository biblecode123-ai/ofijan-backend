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

        $categoryId = DB::table('exam_categories')->whereRaw('LOWER(name) LIKE ?', ['%grade 6%'])->value('id');
        $deptId = DB::table('departments')->whereRaw('LOWER(name) LIKE ?', ['%grade 6%'])->value('id');
        
        if (!$categoryId) {
             throw new \Exception("Category 'Grade 6' not found. Existing: " . DB::table('exam_categories')->pluck('name')->implode(', '));
        }
        if (!$deptId) {
             throw new \Exception("Department 'Grade 6' not found. Existing: " . DB::table('departments')->pluck('name')->implode(', '));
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

        DB::table('exams')->updateOrInsert(
            ['exam_title' => $examTitle],
            [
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
            ]
        );

        $this->command->info("Created exam: $examTitle");
    }
}
