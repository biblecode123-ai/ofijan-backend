<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExamCategorySeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['id' => '1', 'name' => 'Grade 6', 'slug' => 'grade-6', 'description' => 'Grade 6 category', 'time_limit_minutes' => null, 'has_countdown' => '0', 'countdown_type' => null, 'is_real_exam' => '0', 'encrypted_name' => null, 'encrypted_description' => null, 'created_at' => '2026-04-24 22:46:15', 'updated_at' => '2026-04-24 22:46:15', 'deleted_at' => null],
            ['id' => '2', 'name' => 'Grade 8', 'slug' => 'grade-8', 'description' => 'Grade 8 category', 'time_limit_minutes' => null, 'has_countdown' => '0', 'countdown_type' => null, 'is_real_exam' => '0', 'encrypted_name' => null, 'encrypted_description' => null, 'created_at' => '2026-04-24 22:46:15', 'updated_at' => '2026-04-24 22:46:15', 'deleted_at' => null],
            ['id' => '3', 'name' => 'Grade 12-natural', 'slug' => 'grade-12-natural', 'description' => 'Grade 12-natural category', 'time_limit_minutes' => null, 'has_countdown' => '0', 'countdown_type' => null, 'is_real_exam' => '0', 'encrypted_name' => null, 'encrypted_description' => null, 'created_at' => '2026-04-24 22:46:15', 'updated_at' => '2026-04-24 22:46:16', 'deleted_at' => null],
            ['id' => '4', 'name' => 'COC', 'slug' => 'coc', 'description' => 'COC category', 'time_limit_minutes' => null, 'has_countdown' => '0', 'countdown_type' => null, 'is_real_exam' => '0', 'encrypted_name' => null, 'encrypted_description' => null, 'created_at' => '2026-04-24 22:46:16', 'updated_at' => '2026-04-24 22:46:16', 'deleted_at' => null],
            ['id' => '5', 'name' => 'Exit Exam', 'slug' => 'exit-exam', 'description' => 'Exit Exam category', 'time_limit_minutes' => null, 'has_countdown' => '0', 'countdown_type' => null, 'is_real_exam' => '0', 'encrypted_name' => null, 'encrypted_description' => null, 'created_at' => '2026-04-24 22:46:16', 'updated_at' => '2026-04-24 22:46:16', 'deleted_at' => null],
            ['id' => '6', 'name' => 'Job Exam', 'slug' => 'job-exam', 'description' => 'Job Exam category', 'time_limit_minutes' => null, 'has_countdown' => '0', 'countdown_type' => null, 'is_real_exam' => '0', 'encrypted_name' => null, 'encrypted_description' => null, 'created_at' => '2026-04-24 22:46:16', 'updated_at' => '2026-04-24 22:46:16', 'deleted_at' => null],
            ['id' => '7', 'name' => 'GAT', 'slug' => 'gat', 'description' => 'GAT category', 'time_limit_minutes' => null, 'has_countdown' => '0', 'countdown_type' => null, 'is_real_exam' => '0', 'encrypted_name' => null, 'encrypted_description' => null, 'created_at' => '2026-04-24 22:46:16', 'updated_at' => '2026-04-24 22:46:16', 'deleted_at' => null],
            ['id' => '8', 'name' => 'Real Exam', 'slug' => 'real-exam', 'description' => 'Real Exam category', 'time_limit_minutes' => null, 'has_countdown' => '0', 'countdown_type' => null, 'is_real_exam' => '0', 'encrypted_name' => null, 'encrypted_description' => null, 'created_at' => '2026-04-24 22:46:17', 'updated_at' => '2026-04-24 22:46:17', 'deleted_at' => null],
            ['id' => '9', 'name' => 'Quiz', 'slug' => 'quiz', 'description' => 'Quiz category', 'time_limit_minutes' => null, 'has_countdown' => '0', 'countdown_type' => null, 'is_real_exam' => '0', 'encrypted_name' => null, 'encrypted_description' => null, 'created_at' => '2026-04-24 22:46:18', 'updated_at' => '2026-04-24 22:46:18', 'deleted_at' => null],
            ['id' => '10', 'name' => 'Grade 12-social', 'slug' => 'grade-12-social', 'description' => 'Grade 12-social category', 'time_limit_minutes' => null, 'has_countdown' => '0', 'countdown_type' => null, 'is_real_exam' => '0', 'encrypted_name' => null, 'encrypted_description' => null, 'created_at' => '2026-04-24 22:46:19', 'updated_at' => '2026-04-24 22:46:19', 'deleted_at' => null],
            ['id' => '11', 'name' => 'Freshman Exam', 'slug' => 'freshman-exam', 'description' => 'Freshman Course Examinations', 'time_limit_minutes' => null, 'has_countdown' => '0', 'countdown_type' => null, 'is_real_exam' => '0', 'encrypted_name' => null, 'encrypted_description' => null, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
        ];

        foreach (array_chunk($data, 200) as $chunk) {
            DB::table('exam_categories')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'exam_categories'.");

        $this->linkDepartmentsToCategories();
    }

    /**
     * Link departments to their exam categories based on college_id.
     *
     * One exam category has many departments.
     * One department belongs to one exam category.
     */
    private function linkDepartmentsToCategories(): void
    {
        $collegeToCategory = [
            6  => 4,  // COC college       -> COC exam category
            14 => 7,  // Gat college       -> GAT exam category
            13 => 6,  // job college       -> Job Exam exam category
            19 => 11, // Freshman college  -> Freshman Exam exam category
            15 => 1,  // Grade6 college    -> Grade 6 exam category
            16 => 2,  // Grade8 college    -> Grade 8 exam category
            17 => 10, // Grade 12 Social   -> Grade 12-social exam category
            18 => 3,  // Grade 12 Natural  -> Grade 12-natural exam category
        ];

        foreach ($collegeToCategory as $collegeId => $categoryId) {
            $updated = DB::table('departments')
                ->where('college_id', $collegeId)
                ->whereNull('deleted_at')
                ->update(['exam_category_id' => $categoryId]);

            $this->command->info("Linked $updated department(s) (college_id=$collegeId) to exam_category_id=$categoryId.");
        }
    }
}
