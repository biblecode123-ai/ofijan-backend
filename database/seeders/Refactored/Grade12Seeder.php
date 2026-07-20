<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Grade12Seeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        try {
            $this->seedCollege();
            $this->seedDepartments();
            $this->seedCourses();
            $this->command->info('Grade 12 college, departments, and courses seeded successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }

    private function seedCollege(): void
    {
        DB::table('colleges')->insertOrIgnore([
            'id'         => 23,
            'name'       => 'Grade 12',
            'abbreviation' => 'G12',
            'created_at' => now(),
            'updated_at' => now(),
            'deleted_at' => null,
        ]);
    }

    private function seedDepartments(): void
    {
        $data = [
            ['id' => 128, 'name' => 'Grade 12 Social',    'abbreviation' => 'G12S', 'college_id' => 23, 'exam_category_id' => 10, 'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
            ['id' => 129, 'name' => 'Grade 12 Natural',   'abbreviation' => 'G12N', 'college_id' => 23, 'exam_category_id' => 3,  'created_at' => now(), 'updated_at' => now(), 'deleted_at' => null],
        ];

        DB::table('departments')->insertOrIgnore($data);
        $this->command->info('Seeded 2 Grade 12 departments.');
    }

    private function seedCourses(): void
    {
        $socialDeptId  = 128;
        $naturalDeptId = 129;

        // Social-only subjects
        $socialOnly = [
            ['id' => 52, 'code' => 'G12-SS-MATH', 'name' => 'Mathematics (Social)',    'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 53, 'code' => 'G12-SS-GEO',  'name' => 'Geography',               'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 54, 'code' => 'G12-SS-HIST', 'name' => 'History',                 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 55, 'code' => 'G12-SS-ECON', 'name' => 'Economics',               'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 62, 'code' => 'G12-SS-ENG',  'name' => 'English Language (Social)','is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 64, 'code' => 'G12-SS-SAT',  'name' => 'SAT (Social)',             'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        // Natural-only subjects
        $naturalOnly = [
            ['id' => 56, 'code' => 'G12-NS-MATH', 'name' => 'Mathematics (Natural)',   'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 57, 'code' => 'G12-NS-PHY',  'name' => 'Physics',                 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 58, 'code' => 'G12-NS-CHEM', 'name' => 'Chemistry',               'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 59, 'code' => 'G12-NS-BIO',  'name' => 'Biology',                 'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 61, 'code' => 'G12-NS-ENG',  'name' => 'English Language (Natural)','is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 63, 'code' => 'G12-NS-SAT',  'name' => 'SAT (Natural)',            'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        $socialCourses = $socialOnly;
        $naturalCourses = $naturalOnly;

        $allCourses = array_merge($socialCourses, $naturalCourses);

        foreach (array_chunk($allCourses, 100) as $chunk) {
            DB::table('courses')->insertOrIgnore($chunk);
        }
        $this->command->info('Seeded ' . count($allCourses) . ' Grade 12 courses.');

        // Build pivot rows
        $now = now();
        $pivotRows = [];

        foreach ($socialCourses as $course) {
            $pivotRows[] = ['course_id' => $course['id'], 'department_id' => $socialDeptId,  'created_at' => $now, 'updated_at' => $now];
        }

        foreach ($naturalCourses as $course) {
            $pivotRows[] = ['course_id' => $course['id'], 'department_id' => $naturalDeptId, 'created_at' => $now, 'updated_at' => $now];
        }

        foreach (array_chunk($pivotRows, 100) as $chunk) {
            DB::table('course_department')->insertOrIgnore($chunk);
        }
        $this->command->info('Attached ' . count($pivotRows) . ' course-department pivot rows.');
    }
}
