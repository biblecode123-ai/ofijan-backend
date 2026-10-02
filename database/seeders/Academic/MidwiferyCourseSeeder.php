<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MidwiferyCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Midwifery';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Midwifery',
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
            ['id' => 7680, 'code' => 'MidwM2071', 'name' => 'Preconception Care', 'credit_hours' => 2],
            ['id' => 7681, 'code' => 'MidwM2072', 'name' => 'Reproductive Health', 'credit_hours' => 3],
            ['id' => 7682, 'code' => 'MidwM3091', 'name' => 'Family Planning', 'credit_hours' => 4],
            ['id' => 7683, 'code' => 'MidwM2081', 'name' => 'Antenatal Care', 'credit_hours' => 10],
            ['id' => 7684, 'code' => 'MidwM3101', 'name' => 'Labor and Delivery', 'credit_hours' => 11],
            ['id' => 7685, 'code' => 'MidwM3102', 'name' => 'Postnatal Care', 'credit_hours' => 5],
            ['id' => 7686, 'code' => 'MidwM3111', 'name' => 'Gynecology', 'credit_hours' => 5],
            ['id' => 7687, 'code' => 'MidwM3141', 'name' => 'Pediatrics and Child Health', 'credit_hours' => 4],
            ['id' => 7688, 'code' => 'MidwM3131', 'name' => 'Neonatology', 'credit_hours' => 4],
            ['id' => 7689, 'code' => 'MidwM1021', 'name' => 'Fundamentals of Nursing', 'credit_hours' => 3],
            ['id' => 7690, 'code' => 'SPHM2062', 'name' => 'Epidemiology', 'credit_hours' => 2],
            ['id' => 7691, 'code' => 'SPHM2063', 'name' => 'Biostatistics', 'credit_hours' => 3],
            ['id' => 7692, 'code' => 'MidwM4192', 'name' => 'Research Methodology', 'credit_hours' => 2],
            ['id' => 7693, 'code' => 'SPHM3152', 'name' => 'Health Service Management', 'credit_hours' => 1],
            ['id' => 7694, 'code' => 'SPMH2032', 'name' => 'Communicable Disease Control', 'credit_hours' => 2],
            ['id' => 7695, 'code' => 'MidwM1022', 'name' => 'Midwifery Professional Ethics', 'credit_hours' => 1],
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

        $this->command->info('Seeded ' . count($courses) . ' Midwifery exit-exam courses (department ' . $deptId . ').');
    }
}
