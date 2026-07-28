<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Grade9to11Seeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        try {
            $this->seedColleges();
            $this->seedDepartments();
            $this->seedCourses();
            $this->attachDepartments();
            $this->command->info('Grade 9-11 colleges, departments, and courses seeded.');
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }

    private function seedColleges(): void
    {
        $colleges = [
            ['id' => 20, 'name' => 'Grade 9',  'abbreviation' => 'G9',  'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 21, 'name' => 'Grade 10', 'abbreviation' => 'G10', 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 22, 'name' => 'Grade 11', 'abbreviation' => 'G11', 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
        ];

        DB::table('colleges')->insertOrIgnore($colleges);
        $this->command->info('Seeded ' . count($colleges) . ' colleges (Grade 9-11).');
    }

    private function seedDepartments(): void
    {
        $departments = [
            ['id' => 134, 'name' => 'Grade 9',                 'abbreviation' => 'G9',    'college_id' => 20, 'exam_category_id' => 5, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 135, 'name' => 'Grade 10',                'abbreviation' => 'G10',   'college_id' => 21, 'exam_category_id' => 5, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 136, 'name' => 'Grade 11 Natural Science','abbreviation' => 'G11N',  'college_id' => 22, 'exam_category_id' => 5, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 137, 'name' => 'Grade 11 Social Science', 'abbreviation' => 'G11S',  'college_id' => 22, 'exam_category_id' => 5, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
        ];

        DB::table('departments')->insertOrIgnore($departments);
        $this->command->info('Seeded ' . count($departments) . ' departments (Grade 9-11).');
    }

    private function seedCourses(): void
    {
        $courses = [
            // Grade 9 (common)
            ['id' => 200, 'code' => 'G9-ENG',  'name' => 'English',                'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 201, 'code' => 'G9-MATH', 'name' => 'Mathematics',            'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 202, 'code' => 'G9-BIO',  'name' => 'Biology',                'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 203, 'code' => 'G9-CHM',  'name' => 'Chemistry',              'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 204, 'code' => 'G9-PHY',  'name' => 'Physics',                'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 205, 'code' => 'G9-GEO',  'name' => 'Geography',              'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 206, 'code' => 'G9-HIS',  'name' => 'History',                'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 207, 'code' => 'G9-ECN',  'name' => 'Economics',              'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 208, 'code' => 'G9-IT',   'name' => 'Information Technology', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 209, 'code' => 'G9-CIV',  'name' => 'Civics',                 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Grade 10 (common)
            ['id' => 210, 'code' => 'G10-ENG',  'name' => 'English',                'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 211, 'code' => 'G10-MATH', 'name' => 'Mathematics',            'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 212, 'code' => 'G10-BIO',  'name' => 'Biology',                'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 213, 'code' => 'G10-CHM',  'name' => 'Chemistry',              'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 214, 'code' => 'G10-PHY',  'name' => 'Physics',                'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 215, 'code' => 'G10-GEO',  'name' => 'Geography',              'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 216, 'code' => 'G10-HIS',  'name' => 'History',                'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 217, 'code' => 'G10-ECN',  'name' => 'Economics',              'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 218, 'code' => 'G10-IT',   'name' => 'Information Technology', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 219, 'code' => 'G10-CIV',  'name' => 'Civics',                 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Grade 11 Natural Science
            ['id' => 220, 'code' => 'G11N-ENG',  'name' => 'English',                'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 221, 'code' => 'G11N-MATH', 'name' => 'Mathematics',            'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 222, 'code' => 'G11N-PHY',  'name' => 'Physics',                'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 223, 'code' => 'G11N-CHM',  'name' => 'Chemistry',              'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 224, 'code' => 'G11N-BIO',  'name' => 'Biology',                'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 225, 'code' => 'G11N-IT',   'name' => 'Information Technology', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],

            // Grade 11 Social Science
            ['id' => 226, 'code' => 'G11S-ENG',  'name' => 'English',                'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 227, 'code' => 'G11S-MATH', 'name' => 'Mathematics',            'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 228, 'code' => 'G11S-GEO',  'name' => 'Geography',              'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 229, 'code' => 'G11S-HIS',  'name' => 'History',                'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 230, 'code' => 'G11S-ECN',  'name' => 'Economics',              'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 231, 'code' => 'G11S-IT',   'name' => 'Information Technology', 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        foreach (array_chunk($courses, 100) as $chunk) {
            DB::table('courses')->insertOrIgnore($chunk);
        }
        $this->command->info('Seeded ' . count($courses) . ' courses (Grade 9-11).');
    }

    private function attachDepartments(): void
    {
        $now  = now();
        $rows = [];

        $grade9   = range(200, 209); // IDs 200-209
        $grade10  = range(210, 219); // IDs 210-219
        $g11Nat   = range(220, 225); // IDs 220-225
        $g11Soc   = range(226, 231); // IDs 226-231

        $mappings = [
            134 => $grade9,
            135 => $grade10,
            136 => $g11Nat,
            137 => $g11Soc,
        ];

        foreach ($mappings as $deptId => $courseIds) {
            foreach ($courseIds as $courseId) {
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
        $this->command->info('Attached ' . count($rows) . ' course-department pivot rows.');
    }
}
