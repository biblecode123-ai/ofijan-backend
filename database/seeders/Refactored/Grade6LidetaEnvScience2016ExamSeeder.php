<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Grade6LidetaEnvScience2016ExamSeeder extends Seeder
{
    public function run(): void
    {
        $examTitle = 'የ6ኛ ክፍል የአካባቢ ሳይንስ የመጀመሪያ መንፈቅ አመት ሞዴል ፈተና (ጥር 2016 ዓ.ም)';
        $categoryName = 'Grade 6';
        $deptName = 'Grade 6';
        $courseName = 'Environmental Science';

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
                'code' => 'ENV6L',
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
            'description' => 'በአዱስ አበባ ከተማ አስተዲዯር የሌዯታ ክፍሇ ከተማ ትምህርት ፅህፈት ቤት 6ኛ ክፍሌ ተማሪዎች የመጀመሪያ መንፈቀ አመት ሞዳሌ ፈተና (ጥር 2016 ዓ.ም)',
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
