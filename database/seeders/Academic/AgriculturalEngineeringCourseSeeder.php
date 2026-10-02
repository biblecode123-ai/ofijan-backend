<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AgriculturalEngineeringCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Agricultural Engineering';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Agricultural Engineering',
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
            ['id' => 7040, 'code' => 'AGEG 2101', 'name' => 'Fluid Mechanics', 'credit_hours' => 3],
            ['id' => 7041, 'code' => 'AGEG 3132', 'name' => 'Design of Machine Elements', 'credit_hours' => 3],
            ['id' => 7042, 'code' => 'AGEG 3161', 'name' => 'Agricultural Processing Eng. I', 'credit_hours' => 3],
            ['id' => 7043, 'code' => 'AGEG 3163', 'name' => 'Agricultural Processing Eng. II', 'credit_hours' => 3],
            ['id' => 7044, 'code' => 'AGEG 3181', 'name' => 'Alternative Energy Resources', 'credit_hours' => 3],
            ['id' => 7045, 'code' => 'AGEG 2092', 'name' => 'Soil Physics & Mechanics', 'credit_hours' => 2],
            ['id' => 7046, 'code' => 'AGEG 3182', 'name' => 'Farm Power Unit', 'credit_hours' => 3],
            ['id' => 7047, 'code' => 'AGEG 3191', 'name' => 'Farm Implement & Machinery', 'credit_hours' => 2],
            ['id' => 7048, 'code' => 'AGEG 4193', 'name' => 'Maintenance of Agricultural Machineries', 'credit_hours' => 4],
            ['id' => 7049, 'code' => 'AGEG 3211', 'name' => 'Soil and Water Conservation Eng. I', 'credit_hours' => 3],
            ['id' => 7050, 'code' => 'AGEG 4212', 'name' => 'Soil and Water Conservation Eng. II', 'credit_hours' => 3],
            ['id' => 7051, 'code' => 'AGEG 5141', 'name' => 'Research Methods in Agricultural Engineering', 'credit_hours' => 3],
            ['id' => 7052, 'code' => 'AGEG 3192', 'name' => 'Selection and Management of Farm Machinery', 'credit_hours' => 3],
            ['id' => 7053, 'code' => 'AGEG 5204', 'name' => 'Performance Evaluation & Testing', 'credit_hours' => 3],
            ['id' => 7054, 'code' => 'AGEG 3213', 'name' => 'Irrigation Engineering I', 'credit_hours' => 3],
            ['id' => 7055, 'code' => 'AREM 5144', 'name' => 'Farm Management', 'credit_hours' => 3],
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

        $this->command->info('Seeded ' . count($courses) . ' Agricultural Engineering exit-exam courses (department ' . $deptId . ').');
    }
}
