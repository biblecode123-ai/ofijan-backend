<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CivilEngineeringCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Civil Engineering';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Civil Engineering',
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
            ['id' => 4000, 'code' => 'CIVL-101', 'name' => 'Construction Materials', 'credit_hours' => 3],
            ['id' => 4001, 'code' => 'CIVL-102', 'name' => 'Building Construction', 'credit_hours' => 3],
            ['id' => 4002, 'code' => 'CIVL-103', 'name' => 'Contract, Specification and Quantity Surveying', 'credit_hours' => 3],
            ['id' => 4003, 'code' => 'CIVL-104', 'name' => 'Construction Management', 'credit_hours' => 3],
            ['id' => 4004, 'code' => 'CIVL-105', 'name' => 'Reinforced Concrete Structures I', 'credit_hours' => 3],
            ['id' => 4005, 'code' => 'CIVL-106', 'name' => 'Reinforced Concrete Structures II', 'credit_hours' => 3],
            ['id' => 4006, 'code' => 'CIVL-107', 'name' => 'Steel & Timber Structures', 'credit_hours' => 3],
            ['id' => 4007, 'code' => 'CIVL-108', 'name' => 'Fundamentals of Bridge Design', 'credit_hours' => 3],
            ['id' => 4008, 'code' => 'CIVL-109', 'name' => 'Structural Design', 'credit_hours' => 3],
            ['id' => 4009, 'code' => 'CIVL-110', 'name' => 'Soil Mechanics I', 'credit_hours' => 3],
            ['id' => 4010, 'code' => 'CIVL-111', 'name' => 'Soil Mechanics II', 'credit_hours' => 3],
            ['id' => 4011, 'code' => 'CIVL-112', 'name' => 'Foundation Engineering I', 'credit_hours' => 3],
            ['id' => 4012, 'code' => 'CIVL-113', 'name' => 'Foundation Engineering II', 'credit_hours' => 3],
            ['id' => 4013, 'code' => 'CIVL-114', 'name' => 'Transport Engineering', 'credit_hours' => 3],
            ['id' => 4014, 'code' => 'CIVL-115', 'name' => 'Highway Engineering I', 'credit_hours' => 3],
            ['id' => 4015, 'code' => 'CIVL-116', 'name' => 'Highway Engineering II', 'credit_hours' => 3],
            ['id' => 4016, 'code' => 'CIVL-117', 'name' => 'Hydraulic Structures (I)', 'credit_hours' => 3],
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

        $this->command->info('Seeded ' . count($courses) . ' Civil Engineering exit-exam courses (department ' . $deptId . ').');
    }
}
