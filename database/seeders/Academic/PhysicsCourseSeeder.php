<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PhysicsCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Physics';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science in Physics',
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
            ['id' => 5800, 'code' => 'PHYS-101', 'name' => 'Mechanics', 'credit_hours' => 4],
            ['id' => 5801, 'code' => 'PHYS-102', 'name' => 'Fluid and Thermal Physics', 'credit_hours' => 3],
            ['id' => 5802, 'code' => 'PHYS-103', 'name' => 'Classical Mechanics', 'credit_hours' => 3],
            ['id' => 5803, 'code' => 'PHYS-104', 'name' => 'Electromagnetism', 'credit_hours' => 4],
            ['id' => 5804, 'code' => 'PHYS-105', 'name' => 'Electrodynamics I', 'credit_hours' => 3],
            ['id' => 5805, 'code' => 'PHYS-106', 'name' => 'Laser and Optics', 'credit_hours' => 3],
            ['id' => 5806, 'code' => 'PHYS-107', 'name' => 'Modern Physics', 'credit_hours' => 3],
            ['id' => 5807, 'code' => 'PHYS-108', 'name' => 'Quantum Mechanics I', 'credit_hours' => 3],
            ['id' => 5808, 'code' => 'PHYS-109', 'name' => 'Nuclear Physics', 'credit_hours' => 3],
            ['id' => 5809, 'code' => 'PHYS-110', 'name' => 'Statistical Physics', 'credit_hours' => 3],
            ['id' => 5810, 'code' => 'PHYS-111', 'name' => 'Introduction to condensed matter Physics', 'credit_hours' => 3],
            ['id' => 5811, 'code' => 'PHYS-112', 'name' => 'Electronics', 'credit_hours' => 3],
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

        $this->command->info('Seeded ' . count($courses) . ' Physics exit-exam courses (department ' . $deptId . ').');
    }
}
