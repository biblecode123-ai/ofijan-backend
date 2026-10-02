<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CooperativeBusinessManagementCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Cooperative Business Management';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Arts Degree in Cooperative Business Management',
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
            ['id' => 3200, 'code' => 'CPBM-101', 'name' => 'Cooperative Theory and Practice', 'credit_hours' => 3],
            ['id' => 3201, 'code' => 'CPBM-102', 'name' => 'Introduction to Management', 'credit_hours' => 3],
            ['id' => 3202, 'code' => 'CPBM-103', 'name' => 'Cooperative Organization and Management', 'credit_hours' => 3],
            ['id' => 3203, 'code' => 'CPBM-104', 'name' => 'Cooperative Legal System', 'credit_hours' => 2],
            ['id' => 3204, 'code' => 'CPBM-105', 'name' => 'Fundamentals of Accounting I', 'credit_hours' => 3],
            ['id' => 3205, 'code' => 'CPBM-106', 'name' => 'Fundamentals of Accounting II', 'credit_hours' => 3],
            ['id' => 3206, 'code' => 'CPBM-107', 'name' => 'Cost and Management Accounting II', 'credit_hours' => 3],
            ['id' => 3207, 'code' => 'CPBM-108', 'name' => 'Financial Management I', 'credit_hours' => 3],
            ['id' => 3208, 'code' => 'CPBM-109', 'name' => 'Financial Management II', 'credit_hours' => 3],
            ['id' => 3209, 'code' => 'CPBM-110', 'name' => 'Project Management', 'credit_hours' => 3],
            ['id' => 3210, 'code' => 'CPBM-111', 'name' => 'Principles of Marketing', 'credit_hours' => 3],
            ['id' => 3211, 'code' => 'CPBM-112', 'name' => 'Advanced Entrepreneurship and Business Development', 'credit_hours' => 3],
            ['id' => 3212, 'code' => 'CPBM-113', 'name' => 'Strategic Management', 'credit_hours' => 3],
            ['id' => 3213, 'code' => 'CPBM-114', 'name' => 'Business Statistics', 'credit_hours' => 3],
            ['id' => 3214, 'code' => 'CPBM-115', 'name' => 'Research Methods in Cooperatives', 'credit_hours' => 3],
            ['id' => 3215, 'code' => 'CPBM-116', 'name' => 'Human Resource Management', 'credit_hours' => 3],
            ['id' => 3216, 'code' => 'CPBM-117', 'name' => 'Organizational Behaviors', 'credit_hours' => 3],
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

        $this->command->info('Seeded ' . count($courses) . ' Cooperative Business Management exit-exam courses (department ' . $deptId . ').');
    }
}
