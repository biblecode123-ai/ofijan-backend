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
    }
}
