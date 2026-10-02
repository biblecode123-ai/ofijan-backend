<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UrbanTransportManagementCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Urban Transport Management';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science in Urban Transport Management',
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
            ['id' => 6600, 'code' => 'UTRN-101', 'name' => 'Urban and Regional Development Planning', 'credit_hours' => 3],
            ['id' => 6601, 'code' => 'UTRN-102', 'name' => 'Transport Development and Society', 'credit_hours' => 4],
            ['id' => 6602, 'code' => 'UTRN-103', 'name' => 'Urban Transport Economics and Governance', 'credit_hours' => 3],
            ['id' => 6603, 'code' => 'UTRN-104', 'name' => 'Urban Transport Modes and Challenges', 'credit_hours' => 3],
            ['id' => 6604, 'code' => 'UTRN-105', 'name' => 'Fundamentals of Traffic Engineering', 'credit_hours' => 3],
            ['id' => 6605, 'code' => 'UTRN-106', 'name' => 'Urban Transportation and Land Use Modeling', 'credit_hours' => 3],
            ['id' => 6606, 'code' => 'UTRN-107', 'name' => 'Urban transport planning and management', 'credit_hours' => 3],
            ['id' => 6607, 'code' => 'UTRN-108', 'name' => 'Transport Policy', 'credit_hours' => 3],
            ['id' => 6608, 'code' => 'UTRN-109', 'name' => 'Intelligent Transport System', 'credit_hours' => 3],
            ['id' => 6609, 'code' => 'UTRN-110', 'name' => 'Fundamentals of Motor Vehicles and maintenance', 'credit_hours' => 3],
            ['id' => 6610, 'code' => 'UTRN-111', 'name' => 'Ports, terminals and parking management', 'credit_hours' => 3],
            ['id' => 6611, 'code' => 'UTRN-112', 'name' => 'Transport Logistics and Supply Chain Management', 'credit_hours' => 3],
            ['id' => 6612, 'code' => 'UTRN-113', 'name' => 'Road Safety, Transport Rules and Regulations', 'credit_hours' => 4],
            ['id' => 6613, 'code' => 'UTRN-114', 'name' => 'Transport and Environment', 'credit_hours' => 3],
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

        $this->command->info('Seeded ' . count($courses) . ' Urban Transport Management exit-exam courses (department ' . $deptId . ').');
    }
}
