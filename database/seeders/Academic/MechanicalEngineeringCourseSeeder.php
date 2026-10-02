<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MechanicalEngineeringCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Mechanical Engineering';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Mechanical Engineering in BSc.',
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
            ['id' => 5700, 'code' => 'MECH-101', 'name' => 'Engineering Materials (I & II)', 'credit_hours' => 6],
            ['id' => 5701, 'code' => 'MECH-102', 'name' => 'Strength of Materials (I & II)', 'credit_hours' => 6],
            ['id' => 5702, 'code' => 'MECH-103', 'name' => 'Fluid Mechanics', 'credit_hours' => 3],
            ['id' => 5703, 'code' => 'MECH-104', 'name' => 'Heat Transfer', 'credit_hours' => 3],
            ['id' => 5704, 'code' => 'MECH-105', 'name' => 'Refrigeration and Air Conditioning', 'credit_hours' => 3],
            ['id' => 5705, 'code' => 'MECH-106', 'name' => 'Engineering Thermodynamics (I & II)', 'credit_hours' => 6],
            ['id' => 5706, 'code' => 'MECH-107', 'name' => 'Instrumentation and Measurement', 'credit_hours' => 3],
            ['id' => 5707, 'code' => 'MECH-108', 'name' => 'Introduction to Mechatronics', 'credit_hours' => 3],
            ['id' => 5708, 'code' => 'MECH-109', 'name' => 'IC Engine and Reciprocating Machines', 'credit_hours' => 3],
            ['id' => 5709, 'code' => 'MECH-110', 'name' => 'Machine Elements (I & II)', 'credit_hours' => 6],
            ['id' => 5710, 'code' => 'MECH-111', 'name' => 'Turbomachinery', 'credit_hours' => 3],
            ['id' => 5711, 'code' => 'MECH-112', 'name' => 'Mechanism of Machinery', 'credit_hours' => 3],
            ['id' => 5712, 'code' => 'MECH-113', 'name' => 'Materials Handling Equipment', 'credit_hours' => 3],
            ['id' => 5713, 'code' => 'MECH-114', 'name' => 'Manufacturing Engineering (I & II)', 'credit_hours' => 6],
            ['id' => 5714, 'code' => 'MECH-115', 'name' => 'Maintenance of Machinery', 'credit_hours' => 3],
            ['id' => 5715, 'code' => 'MECH-116', 'name' => 'Industrial Management and Engineering Economy', 'credit_hours' => 3],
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

        $this->command->info('Seeded ' . count($courses) . ' Mechanical Engineering exit-exam courses (department ' . $deptId . ').');
    }
}
