<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InformationSystemsCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Information Systems';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'BSc in Information Systems',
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
            ['id' => 5000, 'code' => 'ISYS-101', 'name' => 'Basic Computer Programming', 'credit_hours' => 3],
            ['id' => 5001, 'code' => 'ISYS-102', 'name' => 'Object Oriented Programming', 'credit_hours' => 4],
            ['id' => 5002, 'code' => 'ISYS-103', 'name' => 'Multimedia Information Systems', 'credit_hours' => 3],
            ['id' => 5003, 'code' => 'ISYS-104', 'name' => 'Internet Programming', 'credit_hours' => 3],
            ['id' => 5004, 'code' => 'ISYS-105', 'name' => 'System Analysis and Design', 'credit_hours' => 3],
            ['id' => 5005, 'code' => 'ISYS-106', 'name' => 'Database Systems', 'credit_hours' => 3],
            ['id' => 5006, 'code' => 'ISYS-107', 'name' => 'Introduction to Information Storage and Retrieval', 'credit_hours' => 3],
            ['id' => 5007, 'code' => 'ISYS-108', 'name' => 'Data Communication and Computer Networks', 'credit_hours' => 3],
            ['id' => 5008, 'code' => 'ISYS-109', 'name' => 'Information System Security', 'credit_hours' => 3],
            ['id' => 5009, 'code' => 'ISYS-110', 'name' => 'Fundamentals of Artificial Intelligence', 'credit_hours' => 3],
            ['id' => 5010, 'code' => 'ISYS-111', 'name' => 'Knowledge Management', 'credit_hours' => 3],
            ['id' => 5011, 'code' => 'ISYS-112', 'name' => 'Introduction to Machine Learning', 'credit_hours' => 3],
            ['id' => 5012, 'code' => 'ISYS-113', 'name' => 'Management of Information Systems and Services', 'credit_hours' => 3],
            ['id' => 5013, 'code' => 'ISYS-114', 'name' => 'Information Systems Project Management', 'credit_hours' => 3],
            ['id' => 5014, 'code' => 'ISYS-115', 'name' => 'Enterprise Systems', 'credit_hours' => 3],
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

        $this->command->info('Seeded ' . count($courses) . ' Information Systems exit-exam courses (department ' . $deptId . ').');
    }
}
