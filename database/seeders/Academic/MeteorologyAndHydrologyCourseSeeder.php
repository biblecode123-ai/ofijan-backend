<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MeteorologyAndHydrologyCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Meteorology and Hydrology';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Meteorology and Hydrology',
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
            ['id' => 7640, 'code' => 'METH-101', 'name' => 'Agricultural Meteorology', 'credit_hours' => 3],
            ['id' => 7641, 'code' => 'METH-102', 'name' => 'Satellite and Radar Meteorology', 'credit_hours' => 3],
            ['id' => 7642, 'code' => 'METH-103', 'name' => 'Tropical Meteorology', 'credit_hours' => 2],
            ['id' => 7643, 'code' => 'METH-104', 'name' => 'Atmospheric Dynamics', 'credit_hours' => 3],
            ['id' => 7644, 'code' => 'METH-105', 'name' => 'Atmospheric Thermodynamics', 'credit_hours' => 3],
            ['id' => 7645, 'code' => 'METH-106', 'name' => 'Weather Analysis and Forecasting', 'credit_hours' => 3],
            ['id' => 7646, 'code' => 'METH-107', 'name' => 'Numerical Weather Prediction', 'credit_hours' => 2],
            ['id' => 7647, 'code' => 'METH-108', 'name' => 'The Science of Climate Change', 'credit_hours' => 3],
            ['id' => 7648, 'code' => 'METH-109', 'name' => 'Applied Hydrology', 'credit_hours' => 3],
            ['id' => 7649, 'code' => 'METH-110', 'name' => 'Irrigated Lands Hydrology', 'credit_hours' => 2],
            ['id' => 7650, 'code' => 'METH-111', 'name' => 'Groundwater Hydrology', 'credit_hours' => 3],
            ['id' => 7651, 'code' => 'METH-112', 'name' => 'Hydrological Analysis and Forecasting', 'credit_hours' => 3],
            ['id' => 7652, 'code' => 'METH-113', 'name' => 'Flood and Drought', 'credit_hours' => 2],
            ['id' => 7653, 'code' => 'METH-114', 'name' => 'River and Sediment Transport', 'credit_hours' => 3],
            ['id' => 7654, 'code' => 'METH-115', 'name' => 'Soil and Water Conservation', 'credit_hours' => 2],
            ['id' => 7655, 'code' => 'METH-116', 'name' => 'Water Resources Assessment and Planning', 'credit_hours' => 3],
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

        $this->command->info('Seeded ' . count($courses) . ' Meteorology and Hydrology exit-exam courses (department ' . $deptId . ').');
    }
}
