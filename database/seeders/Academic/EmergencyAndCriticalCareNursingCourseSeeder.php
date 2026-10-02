<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmergencyAndCriticalCareNursingCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Emergency and Critical Care Nursing';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Emergency and Critical Care Nursing',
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
            ['id' => 7240, 'code' => 'NURS-2173', 'name' => 'Clinical Nursing I', 'credit_hours' => 12],
            ['id' => 7241, 'code' => 'NURS-2183', 'name' => 'Clinical Nursing II', 'credit_hours' => 11],
            ['id' => 7242, 'code' => 'ECCN-3193', 'name' => 'Foundation of Emergency and Critical Care Nursing', 'credit_hours' => 6],
            ['id' => 7243, 'code' => 'ECCN-3233', 'name' => 'Emergency and Critical Care Nursing I', 'credit_hours' => 10],
            ['id' => 7244, 'code' => 'ECCN-3263', 'name' => 'Emergency and Critical Care Nursing II', 'credit_hours' => 5],
            ['id' => 7245, 'code' => 'ECCN-4313', 'name' => 'Emergency and Critical Care for Special Populations', 'credit_hours' => 10],
            ['id' => 7246, 'code' => 'ECCN-4323', 'name' => 'Emergency and Critical Care Nursing III', 'credit_hours' => 8],
            ['id' => 7247, 'code' => 'ECCN-3273', 'name' => 'Trauma', 'credit_hours' => 8],
            ['id' => 7248, 'code' => 'SPHM-4342', 'name' => 'Nursing Research Methods', 'credit_hours' => 3],
            ['id' => 7249, 'code' => 'SPH-3252', 'name' => 'Health Promotion and Disease Prevention', 'credit_hours' => 2],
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

        $this->command->info('Seeded ' . count($courses) . ' Emergency and Critical Care Nursing exit-exam courses (department ' . $deptId . ').');
    }
}
