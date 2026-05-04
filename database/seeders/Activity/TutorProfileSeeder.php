<?php

namespace Database\Seeders\Activity;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TutorProfileSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['id' => '1', 'student_id' => '3', 'bio' => 'Experienced math tutor with 5 years of teaching experience. I love helping students understand complex concepts.', 'status' => 'active', 'created_at' => '2026-04-25 03:49:38', 'updated_at' => '2026-04-25 03:49:38', 'deleted_at' => null],
            ['id' => '2', 'student_id' => '64', 'bio' => 'Science enthusiast specializing in physics and chemistry. Patient and dedicated to student success.', 'status' => 'active', 'created_at' => '2026-04-25 03:49:38', 'updated_at' => '2026-04-25 03:49:38', 'deleted_at' => null],
            ['id' => '3', 'student_id' => '65', 'bio' => 'English literature graduate. Helps students improve writing and comprehension skills.', 'status' => 'inactive', 'created_at' => '2026-04-25 03:49:38', 'updated_at' => '2026-04-25 03:49:38', 'deleted_at' => null],
        ];

        foreach (array_chunk($data, 200) as $chunk) {
            DB::table('tutor_profiles')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'tutor_profiles'.");
    }
}
