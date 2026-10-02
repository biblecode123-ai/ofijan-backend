<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChemicalEngineeringCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Chemical Engineering';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Chemical Engineering',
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
            ['id' => 2800, 'code' => 'CHEM-101', 'name' => 'Fundamentals of Chemical Engineering', 'credit_hours' => 3],
            ['id' => 2801, 'code' => 'CHEM-102', 'name' => 'Chemical Engineering Thermodynamics I', 'credit_hours' => 3],
            ['id' => 2802, 'code' => 'CHEM-103', 'name' => 'Chemical Engineering Thermodynamics II', 'credit_hours' => 3],
            ['id' => 2803, 'code' => 'CHEM-104', 'name' => 'Mechanical Unit Operations', 'credit_hours' => 3],
            ['id' => 2804, 'code' => 'CHEM-105', 'name' => 'Fluid Mechanics for Chemical Engineers', 'credit_hours' => 3],
            ['id' => 2805, 'code' => 'CHEM-106', 'name' => 'Chemical Reaction Kinetics', 'credit_hours' => 3],
            ['id' => 2806, 'code' => 'CHEM-107', 'name' => 'Chemical Reactor Design', 'credit_hours' => 3],
            ['id' => 2807, 'code' => 'CHEM-108', 'name' => 'Fundamentals of Biochemical Engineering', 'credit_hours' => 3],
            ['id' => 2808, 'code' => 'CHEM-109', 'name' => 'Thermal Unit Operations', 'credit_hours' => 3],
            ['id' => 2809, 'code' => 'CHEM-110', 'name' => 'Heat and Mass Transfer', 'credit_hours' => 3],
            ['id' => 2810, 'code' => 'CHEM-111', 'name' => 'Mass Transfer Unit Operation', 'credit_hours' => 3],
            ['id' => 2811, 'code' => 'CHEM-112', 'name' => 'Basic Environmental Engineering', 'credit_hours' => 3],
            ['id' => 2812, 'code' => 'CHEM-113', 'name' => 'Process Industries', 'credit_hours' => 3],
            ['id' => 2813, 'code' => 'CHEM-114', 'name' => 'Process Dynamics and Control', 'credit_hours' => 3],
            ['id' => 2814, 'code' => 'CHEM-115', 'name' => 'Fluid Machines in Chemical Engineering', 'credit_hours' => 3],
            ['id' => 2815, 'code' => 'CHEM-116', 'name' => 'Chemical Engineering Apparatus Design', 'credit_hours' => 3],
            ['id' => 2816, 'code' => 'CHEM-117', 'name' => 'Plant Design and Engineering Economics', 'credit_hours' => 3],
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

        $this->command->info('Seeded ' . count($courses) . ' Chemical Engineering exit-exam courses (department ' . $deptId . ').');
    }
}
