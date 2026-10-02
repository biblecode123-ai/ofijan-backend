<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ComputerScienceCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Computer Science';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Computer Science',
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
            ['id' => 3000, 'code' => 'COSC-101', 'name' => 'Software Engineering', 'credit_hours' => 3],
            ['id' => 3001, 'code' => 'COSC-102', 'name' => 'Web Programming', 'credit_hours' => 4],
            ['id' => 3002, 'code' => 'COSC-103', 'name' => 'Fundamental of Database Systems', 'credit_hours' => 3],
            ['id' => 3003, 'code' => 'COSC-104', 'name' => 'Advance Database Systems', 'credit_hours' => 3],
            ['id' => 3004, 'code' => 'COSC-105', 'name' => 'Computer Programming', 'credit_hours' => 3],
            ['id' => 3005, 'code' => 'COSC-106', 'name' => 'Object Oriented Programming', 'credit_hours' => 3],
            ['id' => 3006, 'code' => 'COSC-107', 'name' => 'Design and Analysis of Algorithms', 'credit_hours' => 3],
            ['id' => 3007, 'code' => 'COSC-108', 'name' => 'Data Structure and Algorithms', 'credit_hours' => 3],
            ['id' => 3008, 'code' => 'COSC-109', 'name' => 'Data Communication and Computer Networking', 'credit_hours' => 3],
            ['id' => 3009, 'code' => 'COSC-110', 'name' => 'Computer Security', 'credit_hours' => 3],
            ['id' => 3010, 'code' => 'COSC-111', 'name' => 'Network and System Administration', 'credit_hours' => 3],
            ['id' => 3011, 'code' => 'COSC-112', 'name' => 'Introduction to Artificial Intelligence', 'credit_hours' => 3],
            ['id' => 3012, 'code' => 'COSC-113', 'name' => 'Operating System', 'credit_hours' => 3],
            ['id' => 3013, 'code' => 'COSC-114', 'name' => 'Computer organization and architecture', 'credit_hours' => 3],
            ['id' => 3014, 'code' => 'COSC-115', 'name' => 'Automata and Complexity Theory', 'credit_hours' => 3],
            ['id' => 3015, 'code' => 'COSC-116', 'name' => 'Compiler Design', 'credit_hours' => 3],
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

        $this->command->info('Seeded ' . count($courses) . ' Computer Science exit-exam courses (department ' . $deptId . ').');
    }
}
