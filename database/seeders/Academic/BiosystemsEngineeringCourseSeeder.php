<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BiosystemsEngineeringCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Biosystems Engineering';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Biosystems Engineering',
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
            ['id' => 7160, 'code' => 'BSE-101', 'name' => 'Processing Engineering I', 'credit_hours' => 4],
            ['id' => 7161, 'code' => 'BSE-102', 'name' => 'Processing Engineering II', 'credit_hours' => 4],
            ['id' => 7162, 'code' => 'BSE-103', 'name' => 'Alternative Energy Resources', 'credit_hours' => 5],
            ['id' => 7163, 'code' => 'BSE-104', 'name' => 'Farm Implements and Machinery', 'credit_hours' => 4],
            ['id' => 7164, 'code' => 'BSE-105', 'name' => 'Selection and Management of Farm Machinery', 'credit_hours' => 5],
            ['id' => 7165, 'code' => 'BSE-106', 'name' => 'Maintenance of Agricultural Machinery', 'credit_hours' => 5],
            ['id' => 7166, 'code' => 'BSE-107', 'name' => 'Performance Evaluation and Testing of Farm Machineries', 'credit_hours' => 4],
            ['id' => 7167, 'code' => 'BSE-108', 'name' => 'Farm Power Units', 'credit_hours' => 5],
            ['id' => 7168, 'code' => 'BSE-109', 'name' => 'Hydraulics and Pneumatics Power Control', 'credit_hours' => 4],
            ['id' => 7169, 'code' => 'BSE-110', 'name' => 'Tractor Operation I', 'credit_hours' => 2],
            ['id' => 7170, 'code' => 'BSE-111', 'name' => 'Soil and Water Conservation Engineering I', 'credit_hours' => 4],
            ['id' => 7171, 'code' => 'BSE-112', 'name' => 'Soil and Water Conservation Engineering II', 'credit_hours' => 4],
            ['id' => 7172, 'code' => 'BSE-113', 'name' => 'Land Evaluation and Watershed Management', 'credit_hours' => 4],
            ['id' => 7173, 'code' => 'BSE-114', 'name' => 'Soil Physics and Mechanics', 'credit_hours' => 4],
            ['id' => 7174, 'code' => 'BSE-115', 'name' => 'Irrigation Engineering', 'credit_hours' => 5],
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

        $this->command->info('Seeded ' . count($courses) . ' Biosystems Engineering exit-exam courses (department ' . $deptId . ').');
    }
}
