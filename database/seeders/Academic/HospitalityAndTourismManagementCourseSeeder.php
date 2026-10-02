<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HospitalityAndTourismManagementCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Hospitality and Tourism Management';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Arts Degree in Hospitality and Tourism Management',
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
            ['id' => 4600, 'code' => 'HSTM-101', 'name' => 'Introduction to Travel and Tourism', 'credit_hours' => 3],
            ['id' => 4601, 'code' => 'HSTM-102', 'name' => 'Cultural Tourism Resources of Eth.', 'credit_hours' => 3],
            ['id' => 4602, 'code' => 'HSTM-103', 'name' => 'Natural Tourism Resources of Ethiopia', 'credit_hours' => 3],
            ['id' => 4603, 'code' => 'HSTM-104', 'name' => 'Introduction to Hospitality Operations', 'credit_hours' => 3],
            ['id' => 4604, 'code' => 'HSTM-105', 'name' => 'Front Office Management', 'credit_hours' => 3],
            ['id' => 4605, 'code' => 'HSTM-106', 'name' => 'F & B Procurement & Control', 'credit_hours' => 3],
            ['id' => 4606, 'code' => 'HSTM-107', 'name' => 'Food and beverage service', 'credit_hours' => 3],
            ['id' => 4607, 'code' => 'HSTM-108', 'name' => 'Housekeeping Management', 'credit_hours' => 3],
            ['id' => 4608, 'code' => 'HSTM-109', 'name' => 'Marketing for Hospitality & Tourism', 'credit_hours' => 3],
            ['id' => 4609, 'code' => 'HSTM-110', 'name' => 'Customer Care, Service & Hospitality Ethics', 'credit_hours' => 2],
            ['id' => 4610, 'code' => 'HSTM-111', 'name' => 'Tourism Dev.t Policy & Planning', 'credit_hours' => 3],
            ['id' => 4611, 'code' => 'HSTM-112', 'name' => 'Sustainable Tourism Management', 'credit_hours' => 3],
            ['id' => 4612, 'code' => 'HSTM-113', 'name' => 'Tourism Destination Development & Mgmt.', 'credit_hours' => 3],
            ['id' => 4613, 'code' => 'HSTM-114', 'name' => 'Travel Agency & Tour Operation Management', 'credit_hours' => 3],
            ['id' => 4614, 'code' => 'HSTM-115', 'name' => 'Principles & Practices of Tour Guiding', 'credit_hours' => 2],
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

        $this->command->info('Seeded ' . count($courses) . ' Hospitality and Tourism Management exit-exam courses (department ' . $deptId . ').');
    }
}
