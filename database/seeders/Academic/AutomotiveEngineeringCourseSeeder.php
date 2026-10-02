<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AutomotiveEngineeringCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Automotive Engineering';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Automotive Engineering',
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
            ['id' => 8160, 'code' => 'AUTO-101', 'name' => 'IC Engine and Reciprocating Machines', 'credit_hours' => 5],
            ['id' => 8161, 'code' => 'AUTO-102', 'name' => 'Diesel and Gasoline Engine Overhauling', 'credit_hours' => 5],
            ['id' => 8162, 'code' => 'AUTO-103', 'name' => 'Diesel Mechanics', 'credit_hours' => 5],
            ['id' => 8163, 'code' => 'AUTO-104', 'name' => 'Vehicle Performance Evaluation and Testing', 'credit_hours' => 5],
            ['id' => 8164, 'code' => 'AUTO-105', 'name' => 'Engine Design', 'credit_hours' => 5],
            ['id' => 8165, 'code' => 'AUTO-106', 'name' => 'Automotive Electrical and Electronics System I', 'credit_hours' => 5],
            ['id' => 8166, 'code' => 'AUTO-107', 'name' => 'Automotive Electrical and Electronics System II', 'credit_hours' => 5],
            ['id' => 8167, 'code' => 'AUTO-108', 'name' => 'Modern Automotive System Technology', 'credit_hours' => 5],
            ['id' => 8168, 'code' => 'AUTO-109', 'name' => 'Automotive air conditioning system', 'credit_hours' => 3],
            ['id' => 8169, 'code' => 'AUTO-110', 'name' => 'Suspension and Ride Control', 'credit_hours' => 5],
            ['id' => 8170, 'code' => 'AUTO-111', 'name' => 'Automotive Power Train', 'credit_hours' => 5],
            ['id' => 8171, 'code' => 'AUTO-112', 'name' => 'Construction Machinery and Heavy Equipment Technology', 'credit_hours' => 5],
            ['id' => 8172, 'code' => 'AUTO-113', 'name' => 'Vehicle Dynamics', 'credit_hours' => 5],
            ['id' => 8173, 'code' => 'AUTO-114', 'name' => 'Vehicle Body Engineering and Aerodynamics', 'credit_hours' => 5],
            ['id' => 8174, 'code' => 'AUTO-115', 'name' => 'Fleet Management (Logistics) and Vehicle driving', 'credit_hours' => 5],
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

        $this->command->info('Seeded ' . count($courses) . ' Automotive Engineering exit-exam courses (department ' . $deptId . ').');
    }
}
