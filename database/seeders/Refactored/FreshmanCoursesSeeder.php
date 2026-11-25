<?php

namespace Database\Seeders\Refactored;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FreshmanCoursesSeeder extends Seeder
{
    private const NATURAL_DEPT_ID = 89;
    private const SOCIAL_DEPT_ID  = 90;

    public function run(): void
    {
        $this->seedMissingCourses();
        $this->attachDepartments();
        $this->command->info('Freshman course department links established.');
    }

    private function seedMissingCourses(): void
    {
        $courses = [
            ['id' => 60, 'code' => 'LoCT1011', 'name' => 'Logic and Critical Thinking',              'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 61, 'code' => 'GeES1011', 'name' => 'Geography of Ethiopia and the Horn',       'is_active' => 1, 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('courses')->insertOrIgnore($courses);
        $this->command->info('Seeded ' . count($courses) . ' missing Freshman courses.');
    }

    private function attachDepartments(): void
    {
        $naturalId = self::NATURAL_DEPT_ID;
        $socialId  = self::SOCIAL_DEPT_ID;
        $now       = now();
        $rows      = [];

        // Courses shared by both Natural and Social streams
        // IDs from Academic\CourseSeeder: 9,11,13,20,21,23,24,25 + new 60,61
        $shared = [9, 11, 13, 20, 21, 23, 24, 25, 60, 61];

        // Natural Science only: Math for Natural (18), Physics (12), Biology (10), Chemistry (14)
        $naturalOnly = [10, 12, 14, 18];

        // Social Science only: Math for Social (19), Economics (17), Entrepreneurship (22), Global Trends (15)
        $socialOnly = [15, 17, 19, 22];

        foreach ($shared as $courseId) {
            $rows[] = ['course_id' => $courseId, 'department_id' => $naturalId, 'created_at' => $now, 'updated_at' => $now];
            $rows[] = ['course_id' => $courseId, 'department_id' => $socialId,  'created_at' => $now, 'updated_at' => $now];
        }

        foreach ($naturalOnly as $courseId) {
            $rows[] = ['course_id' => $courseId, 'department_id' => $naturalId, 'created_at' => $now, 'updated_at' => $now];
        }

        foreach ($socialOnly as $courseId) {
            $rows[] = ['course_id' => $courseId, 'department_id' => $socialId,  'created_at' => $now, 'updated_at' => $now];
        }

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('course_department')->insertOrIgnore($chunk);
        }
        $this->command->info('Attached ' . count($rows) . ' Freshman course-department pivot rows.');
    }
}
