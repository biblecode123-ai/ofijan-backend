<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PediatricsNursingCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Pediatrics Nursing';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Pediatrics Nursing',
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
            ['id' => 7880, 'code' => 'PCHN-2173', 'name' => 'Fundamental of Nursing I', 'credit_hours' => 4],
            ['id' => 7881, 'code' => 'PCHN-2183', 'name' => 'Fundamental of Nursing II', 'credit_hours' => 4],
            ['id' => 7882, 'code' => 'PCHN-3273', 'name' => 'Pediatric Nursing I', 'credit_hours' => 14],
            ['id' => 7883, 'code' => 'PCHN-3313', 'name' => 'Pediatric Nursing II', 'credit_hours' => 12],
            ['id' => 7884, 'code' => 'PCHN-4323', 'name' => 'Pediatric Nursing III', 'credit_hours' => 11],
            ['id' => 7885, 'code' => 'NURS-3253', 'name' => 'Maternity Nursing', 'credit_hours' => 1],
            ['id' => 7886, 'code' => 'PCHN-3303', 'name' => 'Neonatal Nursing', 'credit_hours' => 5],
            ['id' => 7887, 'code' => 'PCHN-4101', 'name' => 'Professional Ethics', 'credit_hours' => 4],
            ['id' => 7888, 'code' => 'SPH-3262', 'name' => 'Health Promotion and Disease Prevention', 'credit_hours' => 2],
            ['id' => 7889, 'code' => 'SPH-3282', 'name' => 'Health Policy and Management', 'credit_hours' => 2],
            ['id' => 7890, 'code' => 'SPH-4332', 'name' => 'Nursing Research', 'credit_hours' => 2],
            ['id' => 7891, 'code' => 'SPH-2242', 'name' => 'Measurement of Health and Disease (Biostatistics and Epidemiology)', 'credit_hours' => 3],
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

        $this->command->info('Seeded ' . count($courses) . ' Pediatrics Nursing exit-exam courses (department ' . $deptId . ').');
    }
}
