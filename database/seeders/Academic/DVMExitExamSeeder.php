<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DVMExitExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10050;
        $userId = DB::table('users')->value('id') ?? 1;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');
        if (!$categoryId) {
            $categoryId = DB::table('exam_categories')->insertGetId([
                'name' => 'Exit Exam',
                'slug' => 'exit-exam',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $deptId = DB::table('departments')->where('topic_name', 'Veterinary Medicine')->whereNull('deleted_at')->value('id');
        if (! $deptId) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => 'Veterinary Medicine',
                'college_id' => 1,
                'exam_category_id' => $categoryId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Doctor of Veterinary Medicine (DVM) National Exit Examination',
            'category_id' => $categoryId,
            'department_id' => $deptId,
            'total_time' => 180,
            'passing_percentage' => 50,
            'is_active' => 1,
            'created_by' => $userId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->command?->info('DVM Exit Exam seeded (ID: ' . $examId . ')');
    }
}

