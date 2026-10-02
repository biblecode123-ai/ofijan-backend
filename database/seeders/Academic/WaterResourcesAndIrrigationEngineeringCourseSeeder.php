<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WaterResourcesAndIrrigationEngineeringCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Water Resources and Irrigation Engineering';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Water Resources and Irrigation Engineering',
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
            ['id' => 8360, 'code' => 'WRIE-101', 'name' => 'Construction Planning and Management', 'credit_hours' => 4],
            ['id' => 8361, 'code' => 'WRIE-102', 'name' => 'Construction Materials and Equipment', 'credit_hours' => 3],
            ['id' => 8362, 'code' => 'WRIE-103', 'name' => 'Surface Water Hydrology', 'credit_hours' => 5],
            ['id' => 8363, 'code' => 'WRIE-104', 'name' => 'Groundwater Hydrology', 'credit_hours' => 4],
            ['id' => 8364, 'code' => 'WRIE-105', 'name' => 'Hydraulics II', 'credit_hours' => 5],
            ['id' => 8365, 'code' => 'WRIE-106', 'name' => 'Open Channel Hydraulics', 'credit_hours' => 5],
            ['id' => 8366, 'code' => 'WRIE-107', 'name' => 'River Engineering', 'credit_hours' => 4],
            ['id' => 8367, 'code' => 'WRIE-108', 'name' => 'Dam Engineering -I', 'credit_hours' => 5],
            ['id' => 8368, 'code' => 'WRIE-109', 'name' => 'Dam Engineering -II', 'credit_hours' => 4],
            ['id' => 8369, 'code' => 'WRIE-110', 'name' => 'Surface Irrigation', 'credit_hours' => 5],
            ['id' => 8370, 'code' => 'WRIE-111', 'name' => 'Pressurized Irrigation', 'credit_hours' => 4],
            ['id' => 8371, 'code' => 'WRIE-112', 'name' => 'Drainage Engineering', 'credit_hours' => 5],
            ['id' => 8372, 'code' => 'WRIE-113', 'name' => 'Irrigation Structures', 'credit_hours' => 6],
            ['id' => 8373, 'code' => 'WRIE-114', 'name' => 'Water Resources Planning and Management', 'credit_hours' => 4],
            ['id' => 8374, 'code' => 'WRIE-115', 'name' => 'Water Supply Engineering', 'credit_hours' => 4],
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

        $this->command->info('Seeded ' . count($courses) . ' Water Resources and Irrigation Engineering exit-exam courses (department ' . $deptId . ').');
    }
}
