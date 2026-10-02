<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HydraulicAndWaterResourcesEngineeringCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Hydraulic and Water Resources Engineering';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Hydraulic and Water Resources Engineering',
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
            ['id' => 7400, 'code' => 'HWRE-101', 'name' => 'Hydraulics I', 'credit_hours' => 5],
            ['id' => 7401, 'code' => 'HWRE-102', 'name' => 'Hydraulics II', 'credit_hours' => 5],
            ['id' => 7402, 'code' => 'HWRE-103', 'name' => 'Open Channel Hydraulics', 'credit_hours' => 5],
            ['id' => 7403, 'code' => 'HWRE-104', 'name' => 'Engineering Hydrology', 'credit_hours' => 5],
            ['id' => 7404, 'code' => 'HWRE-105', 'name' => 'Groundwater Engineering', 'credit_hours' => 4],
            ['id' => 7405, 'code' => 'HWRE-106', 'name' => 'Hydraulic Structures I', 'credit_hours' => 4],
            ['id' => 7406, 'code' => 'HWRE-107', 'name' => 'Hydraulic Structures II', 'credit_hours' => 4],
            ['id' => 7407, 'code' => 'HWRE-108', 'name' => 'Hydropower Engineering I', 'credit_hours' => 4],
            ['id' => 7408, 'code' => 'HWRE-109', 'name' => 'Hydropower Engineering II', 'credit_hours' => 5],
            ['id' => 7409, 'code' => 'HWRE-110', 'name' => 'Water Supply & Treatment', 'credit_hours' => 5],
            ['id' => 7410, 'code' => 'HWRE-111', 'name' => 'Irrigation Engineering', 'credit_hours' => 4],
            ['id' => 7411, 'code' => 'HWRE-112', 'name' => 'Water Resources Planning & Management', 'credit_hours' => 4],
            ['id' => 7412, 'code' => 'HWRE-113', 'name' => 'River Engineering and Sediment Transport', 'credit_hours' => 4],
            ['id' => 7413, 'code' => 'HWRE-114', 'name' => 'Construction Materials', 'credit_hours' => 3],
            ['id' => 7414, 'code' => 'HWRE-115', 'name' => 'Construction Planning and Management', 'credit_hours' => 4],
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

        $this->command->info('Seeded ' . count($courses) . ' Hydraulic and Water Resources Engineering exit-exam courses (department ' . $deptId . ').');
    }
}
