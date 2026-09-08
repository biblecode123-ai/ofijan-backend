<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DVMExitExamSeeder extends Seeder
{
    public function run(): void
    {
        $examId = 10050;
        $categoryId = DB::table('exam_categories')->where('slug', 'exit-exam')->value('id');

        DB::table('exams')->updateOrInsert(['id' => $examId], [
            'exam_title' => 'Doctor of Veterinary Medicine (DVM) National Exit Examination',
            'category_id' => $categoryId,
            'department_id' => 146,
            'total_time' => 180,
            'passing_percentage' => 50,
            'is_active' => 1,
            'created_by' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->command?->info('DVM Exit Exam seeded (ID: ' . $examId . ')');
    }
}
