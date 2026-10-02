<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ElectroMechanicalEngineeringCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'ElectroMechanical Engineering';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'B.Sc. In ElectroMechanical Engineering',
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
            ['id' => 3600, 'code' => 'EME-101', 'name' => 'Strength of Materials', 'credit_hours' => 3],
            ['id' => 3601, 'code' => 'EME-102', 'name' => 'Fluid Mechanics', 'credit_hours' => 3],
            ['id' => 3602, 'code' => 'EME-103', 'name' => 'Engineering Thermodynamics', 'credit_hours' => 3],
            ['id' => 3603, 'code' => 'EME-104', 'name' => 'Design of Machine Elements', 'credit_hours' => 6],
            ['id' => 3604, 'code' => 'EME-105', 'name' => 'Theory of Machines and Mechanisms', 'credit_hours' => 3],
            ['id' => 3605, 'code' => 'EME-106', 'name' => 'Industrial Automation and Control', 'credit_hours' => 3],
            ['id' => 3606, 'code' => 'EME-107', 'name' => 'Measurement and Instrumentation Engineering', 'credit_hours' => 3],
            ['id' => 3607, 'code' => 'EME-108', 'name' => 'Design of Electromechanical systems', 'credit_hours' => 6],
            ['id' => 3608, 'code' => 'EME-109', 'name' => 'Introduction to Electrical Machines', 'credit_hours' => 6],
            ['id' => 3609, 'code' => 'EME-110', 'name' => 'Embedded Systems', 'credit_hours' => 3],
            ['id' => 3610, 'code' => 'EME-111', 'name' => 'Power electronics and Electrical drives', 'credit_hours' => 3],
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

        $this->command->info('Seeded ' . count($courses) . ' ElectroMechanical Engineering exit-exam courses (department ' . $deptId . ').');
    }
}
