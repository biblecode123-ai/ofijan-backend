<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DisasterRiskManagementAndSustainableDevelopmentCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Disaster Risk Management and Sustainable Development';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in DRMSD',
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
            ['id' => 3300, 'code' => 'DRMS-101', 'name' => 'Introduction to DRM', 'credit_hours' => 3],
            ['id' => 3301, 'code' => 'DRMS-102', 'name' => 'Natural Hazards', 'credit_hours' => 3],
            ['id' => 3302, 'code' => 'DRMS-103', 'name' => 'Anthropogenic Hazards', 'credit_hours' => 3],
            ['id' => 3303, 'code' => 'DRMS-104', 'name' => 'Climate Change & Disaster', 'credit_hours' => 2],
            ['id' => 3304, 'code' => 'DRMS-105', 'name' => 'Sustainable Development', 'credit_hours' => 3],
            ['id' => 3305, 'code' => 'DRMS-106', 'name' => 'Perception & Identification of Risk', 'credit_hours' => 2],
            ['id' => 3306, 'code' => 'DRMS-107', 'name' => 'EW & Risk Information System', 'credit_hours' => 3],
            ['id' => 3307, 'code' => 'DRMS-108', 'name' => 'Community-Based DRM', 'credit_hours' => 3],
            ['id' => 3308, 'code' => 'DRMS-109', 'name' => 'Environmental & Social Impact Assessment', 'credit_hours' => 3],
            ['id' => 3309, 'code' => 'DRMS-110', 'name' => 'Disaster Risk Reduction', 'credit_hours' => 3],
            ['id' => 3310, 'code' => 'DRMS-111', 'name' => 'Emergency Preparedness & Response', 'credit_hours' => 3],
            ['id' => 3311, 'code' => 'DRMS-112', 'name' => 'Gender, Disaster & Development', 'credit_hours' => 2],
            ['id' => 3312, 'code' => 'DRMS-113', 'name' => 'Risk Governance & Policy', 'credit_hours' => 3],
            ['id' => 3313, 'code' => 'DRMS-114', 'name' => 'Drought and Flood Management', 'credit_hours' => 3],
            ['id' => 3314, 'code' => 'DRMS-115', 'name' => 'Urban Risk Management (Drms3044)', 'credit_hours' => 3],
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

        $this->command->info('Seeded ' . count($courses) . ' Disaster Risk Management and Sustainable Development exit-exam courses (department ' . $deptId . ').');
    }
}
