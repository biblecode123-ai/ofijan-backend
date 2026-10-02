<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CooperativeAccountingAndAuditingCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Cooperative Accounting and Auditing';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Arts Degree in Cooperative Accounting and Auditing',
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
            ['id' => 3100, 'code' => 'CPAA-101', 'name' => 'Cooperative Theory and Practice', 'credit_hours' => 3],
            ['id' => 3101, 'code' => 'CPAA-102', 'name' => 'Cooperative Legal System', 'credit_hours' => 2],
            ['id' => 3102, 'code' => 'CPAA-103', 'name' => 'Cooperative Organization and Management', 'credit_hours' => 3],
            ['id' => 3103, 'code' => 'CPAA-104', 'name' => 'Fundamentals of Accounting I', 'credit_hours' => 3],
            ['id' => 3104, 'code' => 'CPAA-105', 'name' => 'Fundamentals of Accounting II', 'credit_hours' => 3],
            ['id' => 3105, 'code' => 'CPAA-106', 'name' => 'Intermediate Financial Accounting I', 'credit_hours' => 3],
            ['id' => 3106, 'code' => 'CPAA-107', 'name' => 'Intermediate Financial Accounting II', 'credit_hours' => 3],
            ['id' => 3107, 'code' => 'CPAA-108', 'name' => 'Accounting Information System', 'credit_hours' => 3],
            ['id' => 3108, 'code' => 'CPAA-109', 'name' => 'Cost and Management Accounting I', 'credit_hours' => 3],
            ['id' => 3109, 'code' => 'CPAA-110', 'name' => 'Cost and Management Accounting II', 'credit_hours' => 3],
            ['id' => 3110, 'code' => 'CPAA-111', 'name' => 'Financial Management I', 'credit_hours' => 3],
            ['id' => 3111, 'code' => 'CPAA-112', 'name' => 'Financial Management II', 'credit_hours' => 3],
            ['id' => 3112, 'code' => 'CPAA-113', 'name' => 'Financial Cooperatives Administration', 'credit_hours' => 3],
            ['id' => 3113, 'code' => 'CPAA-114', 'name' => 'Investment Analysis and Portfolio Management', 'credit_hours' => 2],
            ['id' => 3114, 'code' => 'CPAA-115', 'name' => 'Cooperative Auditing Principles and Practice', 'credit_hours' => 3],
            ['id' => 3115, 'code' => 'CPAA-116', 'name' => 'Applied Cooperative Auditing', 'credit_hours' => 3],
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

        $this->command->info('Seeded ' . count($courses) . ' Cooperative Accounting and Auditing exit-exam courses (department ' . $deptId . ').');
    }
}
