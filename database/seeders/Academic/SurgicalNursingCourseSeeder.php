<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SurgicalNursingCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Surgical Nursing';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Surgical Nursing',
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
            ['id' => 8080, 'code' => 'SURG-101', 'name' => 'Fundamental of Nursing', 'credit_hours' => 15],
            ['id' => 8081, 'code' => 'SURG-102', 'name' => 'Legal and Ethical practice', 'credit_hours' => 0],
            ['id' => 8082, 'code' => 'SURG-103', 'name' => 'Pharmacology', 'credit_hours' => 1],
            ['id' => 8083, 'code' => 'SURG-104', 'name' => 'Medical Surgical Nursing', 'credit_hours' => 10],
            ['id' => 8084, 'code' => 'SURG-105', 'name' => 'Psychiatry Nursing', 'credit_hours' => 1],
            ['id' => 8085, 'code' => 'SURG-106', 'name' => 'Maternity Nursing', 'credit_hours' => 7],
            ['id' => 8086, 'code' => 'SURG-107', 'name' => 'Pediatrics Nursing', 'credit_hours' => 4],
            ['id' => 8087, 'code' => 'SURG-108', 'name' => 'Surgical Nursing I', 'credit_hours' => 11],
            ['id' => 8088, 'code' => 'SURG-109', 'name' => 'Surgical Nursing II', 'credit_hours' => 13],
            ['id' => 8089, 'code' => 'SURG-110', 'name' => 'Surgical Nursing III', 'credit_hours' => 12],
            ['id' => 8090, 'code' => 'SURG-111', 'name' => 'Minor Surgical Procedures', 'credit_hours' => 5],
            ['id' => 8091, 'code' => 'SURG-112', 'name' => 'Health policy and management', 'credit_hours' => 2],
            ['id' => 8092, 'code' => 'SURG-113', 'name' => 'Nursing research', 'credit_hours' => 2],
            ['id' => 8093, 'code' => 'SURG-114', 'name' => 'Health Education', 'credit_hours' => 2],
            ['id' => 8094, 'code' => 'SURG-115', 'name' => 'Nutrition', 'credit_hours' => 1],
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

        $this->command->info('Seeded ' . count($courses) . ' Surgical Nursing exit-exam courses (department ' . $deptId . ').');
    }
}
