<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HorticultureCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Horticulture';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Horticulture',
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
            ['id' => 4500, 'code' => 'HRTC-101', 'name' => 'Principles and Practices of Protected Horticulture', 'credit_hours' => 4],
            ['id' => 4501, 'code' => 'HRTC-102', 'name' => 'Principles and Practices of Plant Propagation', 'credit_hours' => 4],
            ['id' => 4502, 'code' => 'HRTC-103', 'name' => 'Vegetable Crops Production and Management', 'credit_hours' => 5],
            ['id' => 4503, 'code' => 'HRTC-104', 'name' => 'Root and Tuber Crops Production and Management', 'credit_hours' => 4],
            ['id' => 4504, 'code' => 'HRTC-105', 'name' => 'Tropical Fruit Crops Production and Management', 'credit_hours' => 4],
            ['id' => 4505, 'code' => 'HRTC-106', 'name' => 'Sub-Tropical and Temperate Fruit Crops Production and Management', 'credit_hours' => 4],
            ['id' => 4506, 'code' => 'HRTC-107', 'name' => 'Coffee Production, Processing and Quality Control-', 'credit_hours' => 5],
            ['id' => 4507, 'code' => 'HRTC-108', 'name' => 'Tea Production and Processing', 'credit_hours' => 4],
            ['id' => 4508, 'code' => 'HRTC-109', 'name' => 'Spice, Herbs and Medicinal Plants Production & Processing', 'credit_hours' => 4],
            ['id' => 4509, 'code' => 'HRTC-110', 'name' => 'Floriculture Plant Production and Management', 'credit_hours' => 4],
            ['id' => 4510, 'code' => 'HRTC-111', 'name' => 'Principles and Practices of Landscape Designing', 'credit_hours' => 4],
            ['id' => 4511, 'code' => 'HRTC-112', 'name' => 'Postharvest Physiology and Handling of Horticultural Products', 'credit_hours' => 5],
            ['id' => 4512, 'code' => 'HRTC-113', 'name' => 'Research methods in Horticulture', 'credit_hours' => 2],
            ['id' => 4513, 'code' => 'HRTC-114', 'name' => 'Horticultural crop Entomology', 'credit_hours' => 5],
            ['id' => 4514, 'code' => 'HRTC-115', 'name' => 'Horticultural crop Pathology', 'credit_hours' => 5],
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

        $this->command->info('Seeded ' . count($courses) . ' Horticulture exit-exam courses (department ' . $deptId . ').');
    }
}
