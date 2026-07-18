<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DeptExamCategorySeeder extends Seeder
{
    public function run(): void
    {
        // COC departments (college_id 6) -> exam_category_id 4 (COC)
        DB::table('departments')
            ->where('college_id', 6)
            ->whereNull('exam_category_id')
            ->update(['exam_category_id' => 4]);

        // Freshman departments (college_id 19) -> exam_category_id 11 (Freshman Exam)
        DB::table('departments')
            ->where('college_id', 19)
            ->whereNull('exam_category_id')
            ->update(['exam_category_id' => 11]);

        // All remaining unmapped departments -> exam_category_id 5 (Exit Exam)
        DB::table('departments')
            ->whereNull('exam_category_id')
            ->update(['exam_category_id' => 5]);

        $this->command->info("Updated departments with exam_category_id mappings.");
    }
}
