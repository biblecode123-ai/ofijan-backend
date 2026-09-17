<?php

namespace Database\Seeders\Academic\Nursing;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NursingExitExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10021;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');
        $nursingDeptId = DB::table('departments')->where('name', 'Nursing')->value('id');

        if (!$nursingDeptId) {
            $this->command->error('Nursing department not found!');
            return;
        }

        // Setup Course
        DB::table('courses')->insertOrIgnore([
            ['id' => 34, 'code' => 'NURS-501', 'name' => 'Nursing Exit Exam Preparation', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('course_department')->insertOrIgnore([
            ['course_id' => 34, 'department_id' => $nursingDeptId, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Setup Exam
        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Nursing Exit Exam',
            'category_id' => $categoryId,
            'department_id' => $nursingDeptId,
            'course_id' => 34,
            'total_time' => 180,
            'is_active' => 1,
            'created_by' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Run the 10 parts
        $this->call([
            NursingExitExamPart1::class,
            NursingExitExamPart2::class,
            NursingExitExamPart3::class,
            NursingExitExamPart4::class,
            NursingExitExamPart5::class,
            NursingExitExamPart6::class,
            NursingExitExamPart7::class,
            NursingExitExamPart8::class,
            NursingExitExamPart9::class,
            NursingExitExamPart10::class,
        ]);
        
        $this->command->info('Nursing Exit Exam seeding completed.');
    }
}
