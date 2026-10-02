<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TourismManagementCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Tourism Management';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Arts degree in Tourism Management Program',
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
            ['id' => 6500, 'code' => 'TOUR-101', 'name' => 'Introduction to Travel And Tourism', 'credit_hours' => 3],
            ['id' => 6501, 'code' => 'TOUR-102', 'name' => 'Introduction to Hotel Management', 'credit_hours' => 3],
            ['id' => 6502, 'code' => 'TOUR-103', 'name' => 'Natural Tourism Resources of Ethiopia', 'credit_hours' => 3],
            ['id' => 6503, 'code' => 'TOUR-104', 'name' => 'Cultural Tourism Resources of Ethiopia', 'credit_hours' => 3],
            ['id' => 6504, 'code' => 'TOUR-105', 'name' => 'Sustainable Tourism Management', 'credit_hours' => 3],
            ['id' => 6505, 'code' => 'TOUR-106', 'name' => 'Tourism Destination Development and Management', 'credit_hours' => 3],
            ['id' => 6506, 'code' => 'TOUR-107', 'name' => 'Tourism Development Policy and Planning', 'credit_hours' => 3],
            ['id' => 6507, 'code' => 'TOUR-108', 'name' => 'Travel Agency and Tour Operation Management', 'credit_hours' => 3],
            ['id' => 6508, 'code' => 'TOUR-109', 'name' => 'Event Management', 'credit_hours' => 3],
            ['id' => 6509, 'code' => 'TOUR-110', 'name' => 'Tourism Legislation', 'credit_hours' => 2],
            ['id' => 6510, 'code' => 'TOUR-111', 'name' => 'Principles and Practices of Tour Guiding', 'credit_hours' => 3],
            ['id' => 6511, 'code' => 'TOUR-112', 'name' => 'Tourism Marketing', 'credit_hours' => 3],
            ['id' => 6512, 'code' => 'TOUR-113', 'name' => 'Front Office Management', 'credit_hours' => 3],
            ['id' => 6513, 'code' => 'TOUR-114', 'name' => 'Customer care and Services', 'credit_hours' => 2],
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

        $this->command->info('Seeded ' . count($courses) . ' Tourism Management exit-exam courses (department ' . $deptId . ').');
    }
}
