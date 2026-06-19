<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['id' => 2, 'curriculum_id' => 1, 'code' => 'CS-221', 'name' => 'Data Structures and Algorithms', 'is_active' => 1, 'created_at' => '2026-06-03 00:00:00', 'updated_at' => '2026-06-03 00:00:00'],
            ['id' => 3, 'curriculum_id' => 1, 'code' => 'CS-112', 'name' => 'Introduction to Programming', 'is_active' => 1, 'created_at' => '2026-06-03 00:00:00', 'updated_at' => '2026-06-03 00:00:00'],
            ['id' => 4, 'curriculum_id' => 1, 'code' => 'CS-412', 'name' => 'Software Engineering', 'is_active' => 1, 'created_at' => '2026-06-03 00:00:00', 'updated_at' => '2026-06-03 00:00:00'],
            ['id' => 5, 'curriculum_id' => 2, 'code' => 'CE-201', 'name' => 'Structural Analysis', 'is_active' => 1, 'created_at' => '2026-06-03 00:00:00', 'updated_at' => '2026-06-03 00:00:00'],
            ['id' => 6, 'curriculum_id' => 2, 'code' => 'CE-301', 'name' => 'Reinforced Concrete Design', 'is_active' => 1, 'created_at' => '2026-06-03 00:00:00', 'updated_at' => '2026-06-03 00:00:00'],
            ['id' => 7, 'curriculum_id' => 1, 'code' => 'MATH-201', 'name' => 'Linear Algebra', 'is_active' => 1, 'created_at' => '2026-06-03 00:00:00', 'updated_at' => '2026-06-03 00:00:00'],
            ['id' => 8, 'curriculum_id' => 1, 'code' => 'MATH-301', 'name' => 'Probability and Statistics', 'is_active' => 1, 'created_at' => '2026-06-03 00:00:00', 'updated_at' => '2026-06-03 00:00:00'],
            ['id' => 9, 'curriculum_id' => null, 'code' => 'Anth101', 'name' => 'Anthropology', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 10, 'curriculum_id' => null, 'code' => 'Biol1012', 'name' => 'General Biology', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 11, 'curriculum_id' => null, 'code' => 'FLEU1012', 'name' => 'Communicative English Language Skills II', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 12, 'curriculum_id' => null, 'code' => 'PHYS1011', 'name' => 'General Physics', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 13, 'curriculum_id' => null, 'code' => 'PSYC1011', 'name' => 'General Psychology', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 14, 'curriculum_id' => null, 'code' => 'CHEM1012', 'name' => 'General Chemistry', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 15, 'curriculum_id' => null, 'code' => 'GLAF-1011', 'name' => 'Global Trends', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 16, 'curriculum_id' => null, 'code' => 'SNIE1012', 'name' => 'Inclusiveness', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 17, 'curriculum_id' => null, 'code' => 'Econ1011', 'name' => 'Introduction to Economics', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 18, 'curriculum_id' => null, 'code' => 'Math1011', 'name' => 'Mathematics for Natural Sciences', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 19, 'curriculum_id' => null, 'code' => 'Math1012', 'name' => 'Mathematics for Social Sciences', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 20, 'curriculum_id' => null, 'code' => 'MCED1011', 'name' => 'Moral and Citizenship Education', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 21, 'curriculum_id' => null, 'code' => 'SpSc1011', 'name' => 'Physical Fitness', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 22, 'curriculum_id' => null, 'code' => 'Ente1012', 'name' => 'Entrepreneurship', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 23, 'curriculum_id' => null, 'code' => 'Hist1012', 'name' => 'History of Ethiopia and the Horn', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 24, 'curriculum_id' => null, 'code' => 'FLEn1011', 'name' => "Communicative English Language Skills I", 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 25, 'curriculum_id' => null, 'code' => 'EMTE1011', 'name' => 'Introduction to Emerging Technology', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        // Insert course 1 separately with a fixed timestamp to keep ordering clean
        DB::table('courses')->insertOrIgnore([
            'id' => 1, 'curriculum_id' => 1, 'code' => 'CS-311', 'name' => 'Database Systems', 'is_active' => 1, 'created_at' => '2026-06-03 00:00:00', 'updated_at' => '2026-06-03 00:00:00',
        ]);

        foreach (array_chunk($data, 100) as $chunk) {
            DB::table('courses')->insertOrIgnore($chunk);
        }
        $this->command->info("Seeded " . (count($data) + 1) . " records into 'courses'.");

        // Attach departments via pivot table
        $pivot = [
            // Old courses: course_id => [department_ids]
            1 => [1], 2 => [1], 3 => [1], 4 => [1],
            5 => [2], 6 => [2],
            7 => [3], 8 => [3],
            // Freshman - Natural
            10 => [89], 12 => [89], 14 => [89], 18 => [89],
            // Freshman - Social
            9 => [90], 11 => [90], 13 => [90], 15 => [90], 16 => [90],
            17 => [90], 19 => [90], 20 => [90], 21 => [90], 22 => [90],
             23 => [90], 24 => [90],
             25 => [89, 90],
        ];

        $now = now();
        $rows = [];
        foreach ($pivot as $courseId => $deptIds) {
            foreach ($deptIds as $deptId) {
                $rows[] = [
                    'course_id'    => $courseId,
                    'department_id' => $deptId,
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ];
            }
        }

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('course_department')->insertOrIgnore($chunk);
        }
        $this->command->info("Attached courses to " . count($rows) . " department(s) via 'course_department'.");
    }
}
