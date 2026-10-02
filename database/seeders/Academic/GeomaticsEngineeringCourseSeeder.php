<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GeomaticsEngineeringCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Geomatics Engineering';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Geomatics Engineering',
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
            ['id' => 7320, 'code' => 'GEO-101', 'name' => 'Introduction to Surveying', 'credit_hours' => 3],
            ['id' => 7321, 'code' => 'GEO-102', 'name' => 'Construction Surveying', 'credit_hours' => 3],
            ['id' => 7322, 'code' => 'GEO-103', 'name' => 'Introduction to Cartography', 'credit_hours' => 3],
            ['id' => 7323, 'code' => 'GEO-104', 'name' => 'Digital Cartography', 'credit_hours' => 3],
            ['id' => 7324, 'code' => 'GEO-105', 'name' => 'Topographic Surveying', 'credit_hours' => 3],
            ['id' => 7325, 'code' => 'GEO-106', 'name' => 'GIS I', 'credit_hours' => 3],
            ['id' => 7326, 'code' => 'GEO-107', 'name' => 'GIS II', 'credit_hours' => 3],
            ['id' => 7327, 'code' => 'GEO-108', 'name' => 'Spatial Database Management System', 'credit_hours' => 3],
            ['id' => 7328, 'code' => 'GEO-109', 'name' => 'Cadastral Surveying', 'credit_hours' => 3],
            ['id' => 7329, 'code' => 'GEO-110', 'name' => 'Introduction to Remote Sensing', 'credit_hours' => 3],
            ['id' => 7330, 'code' => 'GEO-111', 'name' => 'Digital Image Analysis', 'credit_hours' => 3],
            ['id' => 7331, 'code' => 'GEO-112', 'name' => 'Introduction to Photogrammetry', 'credit_hours' => 3],
            ['id' => 7332, 'code' => 'GEO-113', 'name' => 'Analytical Photogrammetry', 'credit_hours' => 3],
            ['id' => 7333, 'code' => 'GEO-114', 'name' => 'Introduction to Geodesy', 'credit_hours' => 3],
            ['id' => 7334, 'code' => 'GEO-115', 'name' => 'Advanced Geodesy', 'credit_hours' => 3],
            ['id' => 7335, 'code' => 'GEO-116', 'name' => 'Theory of Errors and Adjustment Computations', 'credit_hours' => 3],
            ['id' => 7336, 'code' => 'GEO-117', 'name' => 'Global Positioning System (GPS)', 'credit_hours' => 3],
            ['id' => 7337, 'code' => 'GEO-118', 'name' => 'Transportation Planning', 'credit_hours' => 3],
            ['id' => 7338, 'code' => 'GEO-119', 'name' => 'Highway Engineering I', 'credit_hours' => 3],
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

        $this->command->info('Seeded ' . count($courses) . ' Geomatics Engineering exit-exam courses (department ' . $deptId . ').');
    }
}
