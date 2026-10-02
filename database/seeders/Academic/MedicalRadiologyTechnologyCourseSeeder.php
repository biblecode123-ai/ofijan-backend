<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MedicalRadiologyTechnologyCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Medical Radiology Technology';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Medical Radiology Technology in BSc.',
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
            ['id' => 7560, 'code' => 'RADCM-2181', 'name' => 'General Radiography', 'credit_hours' => 18],
            ['id' => 7561, 'code' => 'RADIM-4331', 'name' => 'Routine Image Interpretation Module', 'credit_hours' => 10],
            ['id' => 7562, 'code' => 'RADPM-2191', 'name' => 'Special radiographic procedures Module', 'credit_hours' => 5],
            ['id' => 7563, 'code' => 'RADCM-3211', 'name' => 'Basic CT scan Module', 'credit_hours' => 6],
            ['id' => 7564, 'code' => 'RADMM-3231', 'name' => 'Basic MRI Module', 'credit_hours' => 6],
            ['id' => 7565, 'code' => 'RADUM-3281', 'name' => 'Abdomen and pelvic US Module', 'credit_hours' => 8],
            ['id' => 7566, 'code' => 'RADUM-4311', 'name' => 'Ultrasound of Gynaecology & Obstetrics Module', 'credit_hours' => 7],
            ['id' => 7567, 'code' => 'RADQM-3221', 'name' => 'Quality Assurance and Safety Module', 'credit_hours' => 3],
            ['id' => 7568, 'code' => 'IMEDM-3254', 'name' => 'Internal Medicine', 'credit_hours' => 5],
            ['id' => 7569, 'code' => 'SURGM-3264', 'name' => 'Surgery Module', 'credit_hours' => 6],
            ['id' => 7570, 'code' => 'PEDIM-3274', 'name' => 'Paediatrics Module', 'credit_hours' => 3],
            ['id' => 7571, 'code' => 'OBGYM-4304', 'name' => 'Gynaecology and Obstetrics Module', 'credit_hours' => 5],
            ['id' => 7572, 'code' => 'SPHDM-3294', 'name' => 'Measurements of Health and Disease', 'credit_hours' => 3],
            ['id' => 7573, 'code' => 'SPHRM-4324', 'name' => 'Research Methodology', 'credit_hours' => 3],
            ['id' => 7574, 'code' => 'SPHPM-3244', 'name' => 'Health Promotion & Disease Prevention Module', 'credit_hours' => 2],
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

        $this->command->info('Seeded ' . count($courses) . ' Medical Radiology Technology exit-exam courses (department ' . $deptId . ').');
    }
}
