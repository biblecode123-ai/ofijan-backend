<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HotelManagementCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Hotel Management';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Arts Degree in Hotel Management',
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
            ['id' => 4700, 'code' => 'HTLM-101', 'name' => 'Introduction to Hotel Operation', 'credit_hours' => 3],
            ['id' => 4701, 'code' => 'HTLM-102', 'name' => 'Introduction to Travel and Tourism', 'credit_hours' => 2],
            ['id' => 4702, 'code' => 'HTLM-103', 'name' => 'Front Office Management', 'credit_hours' => 3],
            ['id' => 4703, 'code' => 'HTLM-104', 'name' => 'Housekeeping Management', 'credit_hours' => 3],
            ['id' => 4704, 'code' => 'HTLM-105', 'name' => 'Food and Beverage Preparation Management', 'credit_hours' => 3],
            ['id' => 4705, 'code' => 'HTLM-106', 'name' => 'Food and Beverage Service Management', 'credit_hours' => 3],
            ['id' => 4706, 'code' => 'HTLM-107', 'name' => 'Food nutrition and hygiene', 'credit_hours' => 3],
            ['id' => 4707, 'code' => 'HTLM-108', 'name' => 'Customer Care and Service', 'credit_hours' => 2],
            ['id' => 4708, 'code' => 'HTLM-109', 'name' => 'Event management', 'credit_hours' => 3],
            ['id' => 4709, 'code' => 'HTLM-110', 'name' => 'Training and Development in Hotel', 'credit_hours' => 2],
            ['id' => 4710, 'code' => 'HTLM-111', 'name' => 'Hotel engineering and maintenance', 'credit_hours' => 2],
            ['id' => 4711, 'code' => 'HTLM-112', 'name' => 'Food and Beverage Control', 'credit_hours' => 3],
            ['id' => 4712, 'code' => 'HTLM-113', 'name' => 'Marketing for Hotel Management', 'credit_hours' => 3],
            ['id' => 4713, 'code' => 'HTLM-114', 'name' => 'Hotel English', 'credit_hours' => 2],
            ['id' => 4714, 'code' => 'HTLM-115', 'name' => 'Administrative and business communication', 'credit_hours' => 3],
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

        $this->command->info('Seeded ' . count($courses) . ' Hotel Management exit-exam courses (department ' . $deptId . ').');
    }
}
