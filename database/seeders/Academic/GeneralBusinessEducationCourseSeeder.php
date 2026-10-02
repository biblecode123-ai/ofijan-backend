<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GeneralBusinessEducationCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'General Business Education';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Arts Degree in General Business Education',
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
            ['id' => 4300, 'code' => 'GBED-101', 'name' => 'Introduction to Management', 'credit_hours' => 3],
            ['id' => 4301, 'code' => 'GBED-102', 'name' => 'Principles of Marketing', 'credit_hours' => 3],
            ['id' => 4302, 'code' => 'GBED-103', 'name' => 'International marketing', 'credit_hours' => 3],
            ['id' => 4303, 'code' => 'GBED-104', 'name' => 'Principles of Accounting-I', 'credit_hours' => 3],
            ['id' => 4304, 'code' => 'GBED-105', 'name' => 'Public finance and taxation', 'credit_hours' => 3],
            ['id' => 4305, 'code' => 'GBED-106', 'name' => 'Financial management–I', 'credit_hours' => 3],
            ['id' => 4306, 'code' => 'GBED-107', 'name' => 'Entrepreneurship and SBM', 'credit_hours' => 3],
            ['id' => 4307, 'code' => 'GBED-108', 'name' => 'Bank and custom clearing operation', 'credit_hours' => 3],
            ['id' => 4308, 'code' => 'GBED-109', 'name' => 'Fundamental of procurement and supply management', 'credit_hours' => 3],
            ['id' => 4309, 'code' => 'GBED-110', 'name' => 'Research method in business and economics', 'credit_hours' => 3],
            ['id' => 4310, 'code' => 'GBED-111', 'name' => 'Business statistics', 'credit_hours' => 3],
            ['id' => 4311, 'code' => 'GBED-112', 'name' => 'Risk management & insurance', 'credit_hours' => 3],
            ['id' => 4312, 'code' => 'GBED-113', 'name' => 'Operations management', 'credit_hours' => 3],
            ['id' => 4313, 'code' => 'GBED-114', 'name' => 'Mathematics for Management', 'credit_hours' => 3],
            ['id' => 4314, 'code' => 'GBED-115', 'name' => 'Microeconomics I', 'credit_hours' => 3],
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

        $this->command->info('Seeded ' . count($courses) . ' General Business Education exit-exam courses (department ' . $deptId . ').');
    }
}
