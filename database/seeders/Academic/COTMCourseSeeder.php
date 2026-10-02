<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class COTMCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Construction Technology and Management';
        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Construction Technology and Management',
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
            ['id' => 2700, 'code' => 'COTM-101', 'name' => 'Design of Reinforced Concrete Structures', 'credit_hours' => 3],
            ['id' => 2701, 'code' => 'COTM-102', 'name' => 'Design & Construction of Water Works', 'credit_hours' => 3],
            ['id' => 2702, 'code' => 'COTM-103', 'name' => 'Highway Engineering, I & II', 'credit_hours' => 6],
            ['id' => 2703, 'code' => 'COTM-104', 'name' => 'Foundation Engineering', 'credit_hours' => 3],
            ['id' => 2704, 'code' => 'COTM-105', 'name' => 'Construction Materials I & II', 'credit_hours' => 3],
            ['id' => 2705, 'code' => 'COTM-106', 'name' => 'Building construction, I & II', 'credit_hours' => 6],
            ['id' => 2706, 'code' => 'COTM-107', 'name' => 'Modern Construction Technology and BIM', 'credit_hours' => 3],
            ['id' => 2707, 'code' => 'COTM-108', 'name' => 'Construction Specification and Quantity Surveying', 'credit_hours' => 4],
            ['id' => 2708, 'code' => 'COTM-109', 'name' => 'Financial Management in Construction', 'credit_hours' => 3],
            ['id' => 2709, 'code' => 'COTM-110', 'name' => 'Construction Equipment & plant management', 'credit_hours' => 3],
            ['id' => 2710, 'code' => 'COTM-111', 'name' => 'Cost Engineering', 'credit_hours' => 3],
            ['id' => 2711, 'code' => 'COTM-112', 'name' => 'Construction Planning and Scheduling', 'credit_hours' => 4],
            ['id' => 2712, 'code' => 'COTM-113', 'name' => 'Construction Performance & Resource Optimization', 'credit_hours' => 3],
            ['id' => 2713, 'code' => 'COTM-114', 'name' => 'Health and Safety Management in Construction', 'credit_hours' => 3],
            ['id' => 2714, 'code' => 'COTM-115', 'name' => 'Construction Procurement and Contract Management', 'credit_hours' => 3],
            ['id' => 2715, 'code' => 'COTM-116', 'name' => 'Construction site supervision', 'credit_hours' => 2],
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

        $this->command->info('Seeded ' . count($courses) . ' Construction Technology and Management exit-exam courses (department ' . $deptId . ').');
    }
}
