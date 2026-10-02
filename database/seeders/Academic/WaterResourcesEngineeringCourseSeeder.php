<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WaterResourcesEngineeringCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Water Resources Engineering';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Water Resources Engineering',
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
            ['id' => 8440, 'code' => 'WRE2202', 'name' => 'Engineering Hydrology', 'credit_hours' => 3],
            ['id' => 8441, 'code' => 'WRE3204', 'name' => 'Groundwater Engineering', 'credit_hours' => 3],
            ['id' => 8442, 'code' => 'WRE2204', 'name' => 'Hydraulics', 'credit_hours' => 3],
            ['id' => 8443, 'code' => 'WRE3201', 'name' => 'Open Channel Hydraulics', 'credit_hours' => 3],
            ['id' => 8444, 'code' => 'WRE3202', 'name' => 'Hydraulic Structures', 'credit_hours' => 3],
            ['id' => 8445, 'code' => 'WRE4201', 'name' => 'Hydraulic Structures II', 'credit_hours' => 3],
            ['id' => 8446, 'code' => 'WRE4203', 'name' => 'Hydropower Engineering', 'credit_hours' => 3],
            ['id' => 8447, 'code' => 'WRE3205', 'name' => 'Irrigation and Drainage Engineering', 'credit_hours' => 3],
            ['id' => 8448, 'code' => 'WRE5201', 'name' => 'Water Resources Planning & Management', 'credit_hours' => 3],
            ['id' => 8449, 'code' => 'WRE3203', 'name' => 'Water Supply and Sewerage', 'credit_hours' => 3],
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

        $this->command->info('Seeded ' . count($courses) . ' Water Resources Engineering exit-exam courses (department ' . $deptId . ').');
    }
}
