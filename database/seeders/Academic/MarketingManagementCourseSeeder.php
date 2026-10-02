<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MarketingManagementCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Marketing Management';
        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Arts Degree in Marketing Management',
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
            ['id' => 2200, 'code' => 'MKTG-101', 'name' => 'Principles of Marketing', 'credit_hours' => 4],
            ['id' => 2201, 'code' => 'MKTG-102', 'name' => 'Consumer Behaviour', 'credit_hours' => 3],
            ['id' => 2202, 'code' => 'MKTG-103', 'name' => 'Marketing research', 'credit_hours' => 3],
            ['id' => 2203, 'code' => 'MKTG-104', 'name' => 'Integrated Marketing Communication', 'credit_hours' => 3],
            ['id' => 2204, 'code' => 'MKTG-105', 'name' => 'Product & Brand Management', 'credit_hours' => 3],
            ['id' => 2205, 'code' => 'MKTG-106', 'name' => 'Services Marketing', 'credit_hours' => 3],
            ['id' => 2206, 'code' => 'MKTG-107', 'name' => 'E-Marketing', 'credit_hours' => 3],
            ['id' => 2207, 'code' => 'MKTG-108', 'name' => 'Marketing Channel &Logistics Management', 'credit_hours' => 3],
            ['id' => 2208, 'code' => 'MKTG-109', 'name' => 'Sales Management', 'credit_hours' => 4],
            ['id' => 2209, 'code' => 'MKTG-110', 'name' => 'Strategic Marketing Management', 'credit_hours' => 4],
            ['id' => 2210, 'code' => 'MKTG-111', 'name' => 'International Marketing', 'credit_hours' => 3],
            ['id' => 2211, 'code' => 'MKTG-112', 'name' => 'Business Marketing', 'credit_hours' => 3],
            ['id' => 2212, 'code' => 'MKTG-113', 'name' => 'Agricultural & commodity Marketing', 'credit_hours' => 3],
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

        $this->command->info('Seeded ' . count($courses) . ' Marketing Management exit-exam courses (department ' . $deptId . ').');
    }
}
