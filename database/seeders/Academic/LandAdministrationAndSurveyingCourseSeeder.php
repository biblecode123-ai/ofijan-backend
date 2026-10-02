<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LandAdministrationAndSurveyingCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Land Administration and Surveying';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Land Administration and Surveying',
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
            ['id' => 7440, 'code' => 'LAS-101', 'name' => 'Basic Surveying', 'credit_hours' => 4],
            ['id' => 7441, 'code' => 'LAS-102', 'name' => 'Geodetic Surveying', 'credit_hours' => 3],
            ['id' => 7442, 'code' => 'LAS-103', 'name' => 'Satellite Positioning System', 'credit_hours' => 4],
            ['id' => 7443, 'code' => 'LAS-104', 'name' => 'Remote Sensing', 'credit_hours' => 3],
            ['id' => 7444, 'code' => 'LAS-105', 'name' => 'Photogrammetry', 'credit_hours' => 3],
            ['id' => 7445, 'code' => 'LAS-106', 'name' => 'Geographic Information Systems', 'credit_hours' => 5],
            ['id' => 7446, 'code' => 'LAS-107', 'name' => 'Cadastral Survey and Land Registration', 'credit_hours' => 5],
            ['id' => 7447, 'code' => 'LAS-108', 'name' => 'Property Law', 'credit_hours' => 3],
            ['id' => 7448, 'code' => 'LAS-109', 'name' => 'Land Law', 'credit_hours' => 3],
            ['id' => 7449, 'code' => 'LAS-110', 'name' => 'Real Property Valuation', 'credit_hours' => 4],
            ['id' => 7450, 'code' => 'LAS-111', 'name' => 'Quantity Survey', 'credit_hours' => 2],
            ['id' => 7451, 'code' => 'LAS-112', 'name' => 'Rural and Urban Land Use Planning', 'credit_hours' => 4],
            ['id' => 7452, 'code' => 'LAS-113', 'name' => 'Communication & Land Dispute Resolution', 'credit_hours' => 3],
            ['id' => 7453, 'code' => 'LAS-114', 'name' => 'Land Tenure and Policy Reform', 'credit_hours' => 4],
            ['id' => 7454, 'code' => 'LAS-115', 'name' => 'Land Acquisition for Development', 'credit_hours' => 3],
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

        $this->command->info('Seeded ' . count($courses) . ' Land Administration and Surveying exit-exam courses (department ' . $deptId . ').');
    }
}
