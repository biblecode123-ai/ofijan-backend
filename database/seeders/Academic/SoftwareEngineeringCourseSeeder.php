<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SoftwareEngineeringCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Software Engineering';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Software Engineering',
                'college_id' => 1,
                'exam_category_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $this->command->info('Created department ' . $deptName . ' (id ' . $deptId . ').');
        } else {
            $deptId = $dept->id;
        }

        $courses = [
            ['id' => 6200, 'code' => 'SOFT-101', 'name' => 'Computer Programming', 'credit_hours' => 7],
            ['id' => 6201, 'code' => 'SOFT-102', 'name' => 'Fundamental of Data structure and analysis', 'credit_hours' => 7],
            ['id' => 6202, 'code' => 'SOFT-103', 'name' => 'Object Oriented Programming', 'credit_hours' => 5],
            ['id' => 6203, 'code' => 'SOFT-104', 'name' => 'Web Design and Programming', 'credit_hours' => 7],
            ['id' => 6204, 'code' => 'SOFT-105', 'name' => 'Mobile Application Development', 'credit_hours' => 5],
            ['id' => 6205, 'code' => 'SOFT-106', 'name' => 'Fundamentals of Database', 'credit_hours' => 5],
            ['id' => 6206, 'code' => 'SOFT-107', 'name' => 'Fundamentals of Networking', 'credit_hours' => 5],
            ['id' => 6207, 'code' => 'SOFT-108', 'name' => 'Software and information security', 'credit_hours' => 5],
            ['id' => 6208, 'code' => 'SOFT-109', 'name' => 'Fundamentals of Software Engineering', 'credit_hours' => 7],
            ['id' => 6209, 'code' => 'SOFT-110', 'name' => 'Requirement Engineering, Architecture and Design', 'credit_hours' => 7],
            ['id' => 6210, 'code' => 'SOFT-111', 'name' => 'Software Project Management', 'credit_hours' => 5],
            ['id' => 6211, 'code' => 'SOFT-112', 'name' => 'Software Testing, Verification and Quality Assurance', 'credit_hours' => 7],
            ['id' => 6212, 'code' => 'SOFT-113', 'name' => 'Operating System and System Programming', 'credit_hours' => 5],
            ['id' => 6213, 'code' => 'SOFT-114', 'name' => 'Artificial Intelligence', 'credit_hours' => 5],
            ['id' => 6214, 'code' => 'SOFT-115', 'name' => 'Big data Modeling', 'credit_hours' => 5],
        ];

        foreach ($courses as $course) {
            $course['is_active'] = 1;
            $course['created_at'] = now();
            $course['updated_at'] = now();

            DB::table('courses')->insertOrIgnore([$course]);

            DB::table('course_department')->insertOrIgnore([
                'course_id' => $course['id'],
                'department_id' => $deptId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info('Seeded ' . count($courses) . ' Software Engineering exit-exam courses (department ' . $deptId . ').');
    }
}
