<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EnvironmentalHealthCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Environmental Health';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Environmental Health',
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
            ['id' => 7280, 'code' => 'ENVH 3131', 'name' => 'Water supply', 'credit_hours' => 2],
            ['id' => 7281, 'code' => 'ENVH 3083', 'name' => 'Medical entomology and vector control', 'credit_hours' => 2],
            ['id' => 7282, 'code' => 'ENVH 3086', 'name' => 'Food safety management', 'credit_hours' => 4],
            ['id' => 7283, 'code' => 'ENVH 3151', 'name' => 'Solid waste management', 'credit_hours' => 3],
            ['id' => 7284, 'code' => 'ENVH 3152', 'name' => 'Hazardous waste management', 'credit_hours' => 1],
            ['id' => 7285, 'code' => 'ENVH 3133', 'name' => 'Wastewater management and engineering', 'credit_hours' => 3],
            ['id' => 7286, 'code' => 'ENVH 3142', 'name' => 'Air pollution management', 'credit_hours' => 3],
            ['id' => 7287, 'code' => 'ENVH 4172', 'name' => 'Environmental and social impact assessment', 'credit_hours' => 2],
            ['id' => 7288, 'code' => 'ENVH 4094', 'name' => 'Toxicology', 'credit_hours' => 2],
            ['id' => 7289, 'code' => 'ENVH 4095', 'name' => 'Health emergency and disaster risk management', 'credit_hours' => 2],
            ['id' => 7290, 'code' => 'ENVH 3144', 'name' => 'Environmental sampling and quality analysis', 'credit_hours' => 3],
            ['id' => 7291, 'code' => 'ENVH 2141', 'name' => 'Ecology', 'credit_hours' => 2],
            ['id' => 7292, 'code' => 'ENVH 3161', 'name' => 'Residential and institutional health', 'credit_hours' => 2],
            ['id' => 7293, 'code' => 'ENVH 4162', 'name' => 'Occupational health and safety', 'credit_hours' => 3],
            ['id' => 7294, 'code' => 'ENVH 4183', 'name' => 'Environmental health professional ethics', 'credit_hours' => 1],
            ['id' => 7295, 'code' => 'ENVH 4171', 'name' => 'Environmental health law and policy', 'credit_hours' => 1],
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

        $this->command->info('Seeded ' . count($courses) . ' Environmental Health exit-exam courses (department ' . $deptId . ').');
    }
}
