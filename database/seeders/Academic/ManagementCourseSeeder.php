<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ManagementCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Management';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Arts Degree in Management',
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
            ['id' => 5500, 'code' => 'MGMT-101', 'name' => 'Introduction to Management', 'credit_hours' => 3],
            ['id' => 5501, 'code' => 'MGMT-102', 'name' => 'Principles of Marketing', 'credit_hours' => 3],
            ['id' => 5502, 'code' => 'MGMT-103', 'name' => 'International Marketing', 'credit_hours' => 3],
            ['id' => 5503, 'code' => 'MGMT-104', 'name' => 'Human Resource Management', 'credit_hours' => 3],
            ['id' => 5504, 'code' => 'MGMT-105', 'name' => 'Organizational Behaviour', 'credit_hours' => 3],
            ['id' => 5505, 'code' => 'MGMT-106', 'name' => 'Leadership and Change Management', 'credit_hours' => 3],
            ['id' => 5506, 'code' => 'MGMT-107', 'name' => 'Entrepreneurship', 'credit_hours' => 3],
            ['id' => 5507, 'code' => 'MGMT-108', 'name' => 'Management information systems', 'credit_hours' => 3],
            ['id' => 5508, 'code' => 'MGMT-109', 'name' => 'Strategic Management', 'credit_hours' => 3],
            ['id' => 5509, 'code' => 'MGMT-110', 'name' => 'Project Management', 'credit_hours' => 3],
            ['id' => 5510, 'code' => 'MGMT-111', 'name' => 'Business Research Methods', 'credit_hours' => 3],
            ['id' => 5511, 'code' => 'MGMT-112', 'name' => 'Statistics for Management I', 'credit_hours' => 3],
            ['id' => 5512, 'code' => 'MGMT-113', 'name' => 'Statistics for Management II', 'credit_hours' => 3],
            ['id' => 5513, 'code' => 'MGMT-114', 'name' => 'Operations Management', 'credit_hours' => 4],
            ['id' => 5514, 'code' => 'MGMT-115', 'name' => 'Financial Management', 'credit_hours' => 3],
            ['id' => 5515, 'code' => 'MGMT-116', 'name' => 'Operations Research', 'credit_hours' => 4],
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

        $this->command->info('Seeded ' . count($courses) . ' Management exit-exam courses (department ' . $deptId . ').');
    }
}
