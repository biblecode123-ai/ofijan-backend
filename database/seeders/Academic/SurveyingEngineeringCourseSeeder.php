<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SurveyingEngineeringCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Surveying Engineering';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Surveying Engineering',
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
            ['id' => 8120, 'code' => 'SVE-101', 'name' => 'Fundamentals of Surveying', 'credit_hours' => 5],
            ['id' => 8121, 'code' => 'SVE-102', 'name' => 'Route Surveying', 'credit_hours' => 5],
            ['id' => 8122, 'code' => 'SVE-103', 'name' => 'Topographic Surveying', 'credit_hours' => 5],
            ['id' => 8123, 'code' => 'SVE-104', 'name' => 'Construction Surveying', 'credit_hours' => 5],
            ['id' => 8124, 'code' => 'SVE-105', 'name' => 'Cadastral Surveying', 'credit_hours' => 5],
            ['id' => 8125, 'code' => 'SVE-106', 'name' => 'Cartography', 'credit_hours' => 10],
            ['id' => 8126, 'code' => 'SVE-107', 'name' => 'GIS', 'credit_hours' => 10],
            ['id' => 8127, 'code' => 'SVE-108', 'name' => 'Spatial Database Management System', 'credit_hours' => 5],
            ['id' => 8128, 'code' => 'SVE-109', 'name' => 'Remote Sensing', 'credit_hours' => 5],
            ['id' => 8129, 'code' => 'SVE-110', 'name' => 'Digital Image Analysis', 'credit_hours' => 5],
            ['id' => 8130, 'code' => 'SVE-111', 'name' => 'Photogrammetry', 'credit_hours' => 10],
            ['id' => 8131, 'code' => 'SVE-112', 'name' => 'Geodesy (Introduction and Control Surveying)', 'credit_hours' => 5],
            ['id' => 8132, 'code' => 'SVE-113', 'name' => 'Global Positioning System (GPS)', 'credit_hours' => 5],
            ['id' => 8133, 'code' => 'SVE-114', 'name' => 'Adjustment of Surveying Measurements', 'credit_hours' => 5],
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

        $this->command->info('Seeded ' . count($courses) . ' Surveying Engineering exit-exam courses (department ' . $deptId . ').');
    }
}
