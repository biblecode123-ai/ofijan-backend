<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NursingCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Nursing';
        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Comprehensive Nursing',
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
            ['id' => 2600, 'code' => 'NRSG-101', 'name' => 'Foundation of Nursing I', 'credit_hours' => 7],
            ['id' => 2601, 'code' => 'NRSG-102', 'name' => 'Foundation of Nursing II', 'credit_hours' => 13],
            ['id' => 2602, 'code' => 'NRSG-103', 'name' => 'Medical-Surgical Nursing I', 'credit_hours' => 18],
            ['id' => 2603, 'code' => 'NRSG-104', 'name' => 'Medical-Surgical II', 'credit_hours' => 22],
            ['id' => 2604, 'code' => 'NRSG-105', 'name' => 'Pediatric and child health nursing', 'credit_hours' => 13],
            ['id' => 2605, 'code' => 'NRSG-106', 'name' => 'Maternity and Reproductive health nursing', 'credit_hours' => 14],
            ['id' => 2606, 'code' => 'NRSG-107', 'name' => 'Mental Health Nursing', 'credit_hours' => 8],
            ['id' => 2607, 'code' => 'NRSG-108', 'name' => 'Nursing Professional Ethics', 'credit_hours' => 2],
            ['id' => 2608, 'code' => 'NRSG-109', 'name' => 'Nursing Education and curriculum development', 'credit_hours' => 3],
            ['id' => 2609, 'code' => 'NRSG-110', 'name' => 'Nursing Research Methods', 'credit_hours' => 5],
            ['id' => 2610, 'code' => 'NRSG-111', 'name' => 'Measurement of Health and disease', 'credit_hours' => 7],
            ['id' => 2611, 'code' => 'NRSG-112', 'name' => 'Nursing Leadership and management', 'credit_hours' => 7],
            ['id' => 2612, 'code' => 'NRSG-113', 'name' => 'Health Promotion and disease prevention', 'credit_hours' => 5],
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

        $this->command->info('Seeded ' . count($courses) . ' Nursing exit-exam courses (department ' . $deptId . ').');
    }
}
