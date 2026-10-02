<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MedicineCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Medicine';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Doctor of Medicine Degree Program',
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
            ['id' => 7600, 'code' => 'CVLS 2062', 'name' => 'Cardiovascular System and Lymphatic System', 'credit_hours' => 12],
            ['id' => 7601, 'code' => 'NERV 3112', 'name' => 'Nervous System', 'credit_hours' => 12],
            ['id' => 7602, 'code' => 'GITS 3071', 'name' => 'Gastrointestinal System', 'credit_hours' => 10],
            ['id' => 7603, 'code' => 'MSKI 2042', 'name' => 'Musculoskeletal and Integumentary System', 'credit_hours' => 9],
            ['id' => 7604, 'code' => 'RESP 2052', 'name' => 'Respiratory System', 'credit_hours' => 7],
            ['id' => 7605, 'code' => 'RENA 3081', 'name' => 'Renal System', 'credit_hours' => 7],
            ['id' => 7606, 'code' => 'ENDO 3091', 'name' => 'Endocrine System', 'credit_hours' => 7],
            ['id' => 7607, 'code' => 'INFD 3122', 'name' => 'Infectious Diseases and Rural Medicine', 'credit_hours' => 7],
            ['id' => 7608, 'code' => 'HEMA 2032', 'name' => 'Hematology System', 'credit_hours' => 6],
            ['id' => 7609, 'code' => 'INME 4011', 'name' => 'Internal Medicine I and II', 'credit_hours' => 29],
            ['id' => 7610, 'code' => 'DERM 5011', 'name' => 'Dermatology', 'credit_hours' => 5],
            ['id' => 7611, 'code' => 'PEDI 4011', 'name' => 'Pediatrics I and II', 'credit_hours' => 29],
            ['id' => 7612, 'code' => 'SURG 4011', 'name' => 'Surgery I and II', 'credit_hours' => 29],
            ['id' => 7613, 'code' => 'ENT 5011', 'name' => 'ENT', 'credit_hours' => 3],
            ['id' => 7614, 'code' => 'OPHT 5011', 'name' => 'Ophthalmology', 'credit_hours' => 5],
            ['id' => 7615, 'code' => 'OBGY 4011', 'name' => 'Gynecology/Obstetrics I and II', 'credit_hours' => 29],
            ['id' => 7616, 'code' => 'PSYC 5011', 'name' => 'Psychiatry', 'credit_hours' => 7],
            ['id' => 7617, 'code' => 'SPH-401/1', 'name' => 'SPH I: Determinants of Health', 'credit_hours' => 5],
            ['id' => 7618, 'code' => 'SPH-401/2', 'name' => 'SPH II: Measurement of Health and Disease', 'credit_hours' => 5],
            ['id' => 7619, 'code' => 'SPH-402/2', 'name' => 'SPH III: Health Promotion and Disease Prevention', 'credit_hours' => 5],
            ['id' => 7620, 'code' => 'SPH-403/9', 'name' => 'SPH IV: Health Economics, Policy and Management', 'credit_hours' => 5],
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

        $this->command->info('Seeded ' . count($courses) . ' Medicine exit-exam courses (department ' . $deptId . ').');
    }
}
