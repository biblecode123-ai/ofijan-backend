<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['id' => 1, 'curriculum_id' => 1, 'department_id' => 1, 'code' => 'CS-311', 'name' => 'Database Systems', 'is_active' => 1, 'created_at' => '2026-06-03 00:00:00', 'updated_at' => '2026-06-03 00:00:00'],
            ['id' => 2, 'curriculum_id' => 1, 'department_id' => 1, 'code' => 'CS-221', 'name' => 'Data Structures and Algorithms', 'is_active' => 1, 'created_at' => '2026-06-03 00:00:00', 'updated_at' => '2026-06-03 00:00:00'],
            ['id' => 3, 'curriculum_id' => 1, 'department_id' => 1, 'code' => 'CS-112', 'name' => 'Introduction to Programming', 'is_active' => 1, 'created_at' => '2026-06-03 00:00:00', 'updated_at' => '2026-06-03 00:00:00'],
            ['id' => 4, 'curriculum_id' => 1, 'department_id' => 1, 'code' => 'CS-412', 'name' => 'Software Engineering', 'is_active' => 1, 'created_at' => '2026-06-03 00:00:00', 'updated_at' => '2026-06-03 00:00:00'],
            ['id' => 5, 'curriculum_id' => 2, 'department_id' => 2, 'code' => 'CE-201', 'name' => 'Structural Analysis', 'is_active' => 1, 'created_at' => '2026-06-03 00:00:00', 'updated_at' => '2026-06-03 00:00:00'],
            ['id' => 6, 'curriculum_id' => 2, 'department_id' => 2, 'code' => 'CE-301', 'name' => 'Reinforced Concrete Design', 'is_active' => 1, 'created_at' => '2026-06-03 00:00:00', 'updated_at' => '2026-06-03 00:00:00'],
            ['id' => 7, 'curriculum_id' => 1, 'department_id' => 3, 'code' => 'MATH-201', 'name' => 'Linear Algebra', 'is_active' => 1, 'created_at' => '2026-06-03 00:00:00', 'updated_at' => '2026-06-03 00:00:00'],
            ['id' => 8, 'curriculum_id' => 1, 'department_id' => 3, 'code' => 'MATH-301', 'name' => 'Probability and Statistics', 'is_active' => 1, 'created_at' => '2026-06-03 00:00:00', 'updated_at' => '2026-06-03 00:00:00'],
            // Freshman courses under department_id 89 (Freshman - Natural)
            ['id' => 9, 'curriculum_id' => null, 'department_id' => 90, 'code' => 'Anth101', 'name' => 'Anthropology', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 10, 'curriculum_id' => null, 'department_id' => 89, 'code' => 'Biol1012', 'name' => 'General Biology', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 11, 'curriculum_id' => null, 'department_id' => 90, 'code' => 'FLEU1012', 'name' => 'Communicative English Language Skills II', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 12, 'curriculum_id' => null, 'department_id' => 89, 'code' => 'PHYS1011', 'name' => 'General Physics', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 13, 'curriculum_id' => null, 'department_id' => 90, 'code' => 'PSYC1011', 'name' => 'General Psychology', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($data, 100) as $chunk) {
            DB::table('courses')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . count($data) . " records into 'courses'.");
    }
}
