<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ElectricalAndComputerEngineeringCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Electrical and Computer Engineering';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Electrical and Computer Engineering',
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
            ['id' => 3500, 'code' => 'ECE-101', 'name' => 'Fundamental of Electrical Engineering', 'credit_hours' => 5],
            ['id' => 3501, 'code' => 'ECE-102', 'name' => 'Computer programming (Introduction to computing)', 'credit_hours' => 5],
            ['id' => 3502, 'code' => 'ECE-103', 'name' => 'Applied Electronics (I)', 'credit_hours' => 5],
            ['id' => 3503, 'code' => 'ECE-104', 'name' => 'Signals and system analysis', 'credit_hours' => 5],
            ['id' => 3504, 'code' => 'ECE-105', 'name' => 'Digital Logic Design', 'credit_hours' => 5],
            ['id' => 3505, 'code' => 'ECE-106', 'name' => 'Network analysis and synthesis', 'credit_hours' => 5],
            ['id' => 3506, 'code' => 'ECE-107', 'name' => 'Object oriented programming', 'credit_hours' => 5],
            ['id' => 3507, 'code' => 'ECE-108', 'name' => 'Computer architecture and organization', 'credit_hours' => 5],
            ['id' => 3508, 'code' => 'ECE-109', 'name' => 'Microcomputers and Interfacing', 'credit_hours' => 5],
            ['id' => 3509, 'code' => 'ECE-110', 'name' => 'Data Communication and Computer Networks', 'credit_hours' => 5],
            ['id' => 3510, 'code' => 'ECE-111', 'name' => 'Embedded Systems', 'credit_hours' => 5],
            ['id' => 3511, 'code' => 'ECE-112', 'name' => 'Data structure', 'credit_hours' => 5],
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

        $this->command->info('Seeded ' . count($courses) . ' Electrical and Computer Engineering exit-exam courses (department ' . $deptId . ').');
    }
}
