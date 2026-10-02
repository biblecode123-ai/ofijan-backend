<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PetroleumEngineeringCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Petroleum Engineering';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Petroleum Engineering',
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
            ['id' => 7920, 'code' => 'PETR-101', 'name' => 'Petroleum HSE (Health, Safety and Environment)', 'credit_hours' => 5],
            ['id' => 7921, 'code' => 'PETR-102', 'name' => 'Mechanics of Materials- (Statics & Dynamics)', 'credit_hours' => 5],
            ['id' => 7922, 'code' => 'PETR-103', 'name' => 'Fluid Mechanics', 'credit_hours' => 5],
            ['id' => 7923, 'code' => 'PETR-104', 'name' => 'Drilling Engineering', 'credit_hours' => 5],
            ['id' => 7924, 'code' => 'PETR-105', 'name' => 'Introductory Applied Structural Geology', 'credit_hours' => 5],
            ['id' => 7925, 'code' => 'PETR-106', 'name' => 'Well Completion and Design', 'credit_hours' => 5],
            ['id' => 7926, 'code' => 'PETR-107', 'name' => 'Reservoir Engineering', 'credit_hours' => 5],
            ['id' => 7927, 'code' => 'PETR-108', 'name' => 'Petroleum Economics and Asset Evaluation', 'credit_hours' => 5],
            ['id' => 7928, 'code' => 'PETR-109', 'name' => 'Enhanced Oil Recovery (EOR)', 'credit_hours' => 5],
            ['id' => 7929, 'code' => 'PETR-110', 'name' => 'Production Engineering', 'credit_hours' => 5],
            ['id' => 7930, 'code' => 'PETR-111', 'name' => 'Fundamentals of Liquefied Natural Gas (LNG)', 'credit_hours' => 5],
            ['id' => 7931, 'code' => 'PETR-112', 'name' => 'Project Management in The Oil and Gas Industry', 'credit_hours' => 5],
            ['id' => 7932, 'code' => 'PETR-113', 'name' => 'Petroleum Surface Facilities Design and Operations', 'credit_hours' => 5],
            ['id' => 7933, 'code' => 'PETR-114', 'name' => 'Data Science in Petroleum Using Python', 'credit_hours' => 5],
            ['id' => 7934, 'code' => 'PETR-115', 'name' => 'Numerical Methods for Engineers', 'credit_hours' => 5],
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

        $this->command->info('Seeded ' . count($courses) . ' Petroleum Engineering exit-exam courses (department ' . $deptId . ').');
    }
}
