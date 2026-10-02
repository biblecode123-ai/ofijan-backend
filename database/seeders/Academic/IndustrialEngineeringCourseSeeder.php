<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class IndustrialEngineeringCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Industrial Engineering';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Industrial Engineering',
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
            ['id' => 4800, 'code' => 'INDE-101', 'name' => 'Production Planning and Control-I', 'credit_hours' => 3],
            ['id' => 4801, 'code' => 'INDE-102', 'name' => 'Production Planning and Control-II', 'credit_hours' => 3],
            ['id' => 4802, 'code' => 'INDE-103', 'name' => 'Supply Chain Management and Logistics', 'credit_hours' => 3],
            ['id' => 4803, 'code' => 'INDE-104', 'name' => 'Methods and Value Engineering', 'credit_hours' => 3],
            ['id' => 4804, 'code' => 'INDE-105', 'name' => 'Maintenance Engineering and Management', 'credit_hours' => 3],
            ['id' => 4805, 'code' => 'INDE-106', 'name' => 'Statistical Quality Control', 'credit_hours' => 3],
            ['id' => 4806, 'code' => 'INDE-107', 'name' => 'Quality Management System', 'credit_hours' => 3],
            ['id' => 4807, 'code' => 'INDE-108', 'name' => 'Manufacturing Process-I', 'credit_hours' => 3],
            ['id' => 4808, 'code' => 'INDE-109', 'name' => 'Manufacturing Process-II', 'credit_hours' => 3],
            ['id' => 4809, 'code' => 'INDE-110', 'name' => 'Facility Lay out Design and Material Handling', 'credit_hours' => 3],
            ['id' => 4810, 'code' => 'INDE-111', 'name' => 'Ergonomics and Industrial Safety', 'credit_hours' => 3],
            ['id' => 4811, 'code' => 'INDE-112', 'name' => 'Operations Research-I', 'credit_hours' => 3],
            ['id' => 4812, 'code' => 'INDE-113', 'name' => 'Operations Research-II', 'credit_hours' => 3],
            ['id' => 4813, 'code' => 'INDE-114', 'name' => 'Engineering Economics and Costing', 'credit_hours' => 3],
            ['id' => 4814, 'code' => 'INDE-115', 'name' => 'Project Management', 'credit_hours' => 3],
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

        $this->command->info('Seeded ' . count($courses) . ' Industrial Engineering exit-exam courses (department ' . $deptId . ').');
    }
}
