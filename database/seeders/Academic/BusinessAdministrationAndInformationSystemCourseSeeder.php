<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BusinessAdministrationAndInformationSystemCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Business Administration and Information System';
        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Arts Degree in Business Administration and Information Systems (BAIS)',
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
            ['id' => 2300, 'code' => 'BAIS-101', 'name' => 'Information Systems Management', 'credit_hours' => 3],
            ['id' => 2301, 'code' => 'BAIS-102', 'name' => 'SAD I: Fundamentals of System Analysis and Design', 'credit_hours' => 3],
            ['id' => 2302, 'code' => 'BAIS-103', 'name' => 'E-commerce', 'credit_hours' => 3],
            ['id' => 2303, 'code' => 'BAIS-104', 'name' => 'Web page development', 'credit_hours' => 3],
            ['id' => 2304, 'code' => 'BAIS-105', 'name' => 'Business Intelligence and Decision Support System', 'credit_hours' => 3],
            ['id' => 2305, 'code' => 'BAIS-106', 'name' => 'Business Statistics', 'credit_hours' => 3],
            ['id' => 2306, 'code' => 'BAIS-107', 'name' => 'Operations Research', 'credit_hours' => 3],
            ['id' => 2307, 'code' => 'BAIS-108', 'name' => 'Risk Management and Insurance', 'credit_hours' => 3],
            ['id' => 2308, 'code' => 'BAIS-109', 'name' => 'Database Systems & Database Design and Programming Using SQL', 'credit_hours' => 3],
            ['id' => 2309, 'code' => 'BAIS-110', 'name' => 'Operations Management', 'credit_hours' => 3],
            ['id' => 2310, 'code' => 'BAIS-111', 'name' => 'Project Management', 'credit_hours' => 3],
            ['id' => 2311, 'code' => 'BAIS-112', 'name' => 'Principles of Marketing', 'credit_hours' => 3],
            ['id' => 2312, 'code' => 'BAIS-113', 'name' => 'Human Resource Management', 'credit_hours' => 3],
            ['id' => 2313, 'code' => 'BAIS-114', 'name' => 'Organizational Behavior', 'credit_hours' => 3],
            ['id' => 2314, 'code' => 'BAIS-115', 'name' => 'Strategic Management', 'credit_hours' => 3],
            ['id' => 2315, 'code' => 'BAIS-116', 'name' => 'Cost and Managerial Accounting', 'credit_hours' => 3],
            ['id' => 2316, 'code' => 'BAIS-117', 'name' => 'Financial management', 'credit_hours' => 3],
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

        $this->command->info('Seeded ' . count($courses) . ' Business Administration and Information System exit-exam courses (department ' . $deptId . ').');
    }
}
