<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PublicAdministrationAndDevelopmentManagementCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Public Administration and Development Management';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Arts Degree in Public Administration and Development Management (Public Administration)',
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
            ['id' => 5900, 'code' => 'PADM-101', 'name' => 'Introduction to Public Administration', 'credit_hours' => 3],
            ['id' => 5901, 'code' => 'PADM-102', 'name' => 'Introduction to Development Management', 'credit_hours' => 3],
            ['id' => 5902, 'code' => 'PADM-103', 'name' => 'Project Planning and Management', 'credit_hours' => 3],
            ['id' => 5903, 'code' => 'PADM-104', 'name' => 'Theories and Politics of Development', 'credit_hours' => 3],
            ['id' => 5904, 'code' => 'PADM-105', 'name' => 'Ethics in Public Administration', 'credit_hours' => 2],
            ['id' => 5905, 'code' => 'PADM-106', 'name' => 'Public Financial Administration and Budgeting', 'credit_hours' => 3],
            ['id' => 5906, 'code' => 'PADM-107', 'name' => 'Public Policy Analysis and Implementation', 'credit_hours' => 3],
            ['id' => 5907, 'code' => 'PADM-108', 'name' => 'Public Service Delivery and E-Governance', 'credit_hours' => 2],
            ['id' => 5908, 'code' => 'PADM-109', 'name' => 'Human Resource Management', 'credit_hours' => 3],
            ['id' => 5909, 'code' => 'PADM-110', 'name' => 'Governance and Management of NGOs', 'credit_hours' => 3],
            ['id' => 5910, 'code' => 'PADM-111', 'name' => 'Governance and Management of Public Enterprises', 'credit_hours' => 3],
            ['id' => 5911, 'code' => 'PADM-112', 'name' => 'Strategic Planning and Management', 'credit_hours' => 3],
            ['id' => 5912, 'code' => 'PADM-113', 'name' => 'Urban Governance and Administration', 'credit_hours' => 3],
            ['id' => 5913, 'code' => 'PADM-114', 'name' => 'Organization Theory and Behavior', 'credit_hours' => 3],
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

        $this->command->info('Seeded ' . count($courses) . ' Public Administration and Development Management exit-exam courses (department ' . $deptId . ').');
    }
}
