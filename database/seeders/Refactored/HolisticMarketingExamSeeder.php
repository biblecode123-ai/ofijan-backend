<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HolisticMarketingExamSeeder extends Seeder
{
    public function run(): void
    {
        $examTitle = 'HOLISTIC INSTITUTIONAL ASSESSMENT MARKETING AND SALES MANAGEMENT Level II- IV';
        $cocCollegeId = 6;
        $deptId = 127; // Marketing and Sales Management
        $categoryId = 4; // COC category
        $createdBy = 1; // admin

        $existing = DB::table('exams')->where('exam_title', $examTitle)->first();
        if ($existing) {
            $this->command->info("Exam '$examTitle' already exists (ID {$existing->id}). Skipping.");
            return;
        }

        DB::table('exams')->insert([
            'exam_title' => $examTitle,
            'academic_year' => null,
            'description' => null,
            'password' => null,
            'category_id' => $categoryId,
            'department_id' => $deptId,
            'course_id' => null,
            'total_time' => null,
            'passing_percentage' => 55,
            'created_by' => $createdBy,
            'is_active' => true,
            'is_premium' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->command->info("Created exam: $examTitle");
    }
}
