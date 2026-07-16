<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Grade12MathNaturalExamSeeder extends Seeder
{
    public function run(): void
    {
        $examTitle = 'ESSLCE MATHEMATICS SIMULATED EXAM';
        $categoryId = 3; // Grade 12-natural
        $deptId = 129;   // Grade 12 Natural
        $courseId = 56;  // Mathematics (Natural)
        $createdBy = 1;  // admin

        $existing = DB::table('exams')->where('exam_title', $examTitle)->first();
        if ($existing) {
            $this->command->info("Exam '$examTitle' already exists (ID {$existing->id}). Skipping.");
            return;
        }

        DB::table('exams')->insert([
            'exam_title' => $examTitle,
            'academic_year' => null,
            'description' => 'ESSLCE Mathematics simulated exam for Grade 12 Natural stream. 61 multiple-choice questions.',
            'password' => null,
            'category_id' => $categoryId,
            'department_id' => $deptId,
            'course_id' => $courseId,
            'total_time' => 120,
            'passing_percentage' => 50,
            'created_by' => $createdBy,
            'is_active' => true,
            'is_premium' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->command->info("Created exam: $examTitle");
    }
}
