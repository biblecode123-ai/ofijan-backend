<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Grade6OromooExamSeeder extends Seeder
{
    public function run(): void
    {
        $examTitle = 'Kutaa 6ffaa — Semester 1 — Bara 2018 (Afaan Oromoo)';
        $categoryName = 'Grade 6';
        $deptName = 'Grade 6';
        $courseName = 'Afaan Oromoo';

        $categoryId = DB::table('exam_categories')->where('name', $categoryName)->value('id');
        $deptId = DB::table('departments')->where('name', $deptName)->value('id');
        
        $courseId = DB::table('courses')->where('name', $courseName)->value('id');
        if (!$courseId) {
            $courseId = DB::table('courses')->insertGetId([
                'name' => $courseName,
                'code' => 'ORO6',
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
            'description' => 'Kutaa 6ffaa — Semester 1 — Bara 2018 (Afaan Oromoo)',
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
