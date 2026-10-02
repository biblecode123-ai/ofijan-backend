<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WaterSupplyAndEnvironmentalEngineeringCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Water Supply and Environmental Engineering';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Water Supply and Environmental Engineering',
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
            ['id' => 8400, 'code' => 'WSEE-101', 'name' => 'Water supply Engineering', 'credit_hours' => 3],
            ['id' => 8401, 'code' => 'WSEE-102', 'name' => 'Water treatment', 'credit_hours' => 3],
            ['id' => 8402, 'code' => 'WSEE-103', 'name' => 'Community water supply and Sanitation', 'credit_hours' => 2],
            ['id' => 8403, 'code' => 'WSEE-104', 'name' => 'Sewer system', 'credit_hours' => 3],
            ['id' => 8404, 'code' => 'WSEE-105', 'name' => 'Wastewater treatment', 'credit_hours' => 4],
            ['id' => 8405, 'code' => 'WSEE-106', 'name' => 'Solid and hazardous waste management', 'credit_hours' => 2],
            ['id' => 8406, 'code' => 'WSEE-107', 'name' => 'Air, noise and soil pollution and management', 'credit_hours' => 3],
            ['id' => 8407, 'code' => 'WSEE-108', 'name' => 'Introduction to Environmental Engineering', 'credit_hours' => 2],
            ['id' => 8408, 'code' => 'WSEE-109', 'name' => 'Environmental Impact Assessment', 'credit_hours' => 2],
            ['id' => 8409, 'code' => 'WSEE-110', 'name' => 'Groundwater Hydrology', 'credit_hours' => 3],
            ['id' => 8410, 'code' => 'WSEE-111', 'name' => 'Water and Environmental law', 'credit_hours' => 2],
            ['id' => 8411, 'code' => 'WSEE-112', 'name' => 'Water supply and sanitation Installation', 'credit_hours' => 3],
            ['id' => 8412, 'code' => 'WSEE-113', 'name' => 'Water Quality Management and Modeling', 'credit_hours' => 2],
            ['id' => 8413, 'code' => 'WSEE-114', 'name' => 'Sanitation', 'credit_hours' => 2],
            ['id' => 8414, 'code' => 'WSEE-115', 'name' => 'Construction materials', 'credit_hours' => 2],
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

        $this->command->info('Seeded ' . count($courses) . ' Water Supply and Environmental Engineering exit-exam courses (department ' . $deptId . ').');
    }
}
