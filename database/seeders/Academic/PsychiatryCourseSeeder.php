<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PsychiatryCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Psychiatry';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Psychiatry',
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
            ['id' => 8000, 'code' => 'SPH 2042', 'name' => 'Health promotion & disease prevention', 'credit_hours' => 5],
            ['id' => 8001, 'code' => 'PSYC 3043', 'name' => 'Community psychiatry', 'credit_hours' => 5],
            ['id' => 8002, 'code' => 'SPH 4032', 'name' => 'Research Methodology', 'credit_hours' => 5],
            ['id' => 8003, 'code' => 'PSYC 2053', 'name' => 'Foundation of Psychiatry I', 'credit_hours' => 2],
            ['id' => 8004, 'code' => 'PSYC 2063', 'name' => 'Foundation of Psychiatry II', 'credit_hours' => 2],
            ['id' => 8005, 'code' => 'PSYC 3023', 'name' => 'Major Psychiatry I', 'credit_hours' => 6],
            ['id' => 8006, 'code' => 'PSYC 3033', 'name' => 'Major Psychiatry II', 'credit_hours' => 7],
            ['id' => 8007, 'code' => 'PSYC 3063', 'name' => 'Minor Psychiatry', 'credit_hours' => 6],
            ['id' => 8008, 'code' => 'PSYC 3073', 'name' => 'Child & Adolescent Psychiatry', 'credit_hours' => 5],
            ['id' => 8009, 'code' => 'PSYC 3053', 'name' => 'Substance related and Addictive disorders', 'credit_hours' => 7],
            ['id' => 8010, 'code' => 'PSYC 4053', 'name' => 'Consultation liaison psychiatry', 'credit_hours' => 6],
            ['id' => 8011, 'code' => 'PSYC 3033', 'name' => 'Ethics and Forensic psychiatry', 'credit_hours' => 1],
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

        $this->command->info('Seeded ' . count($courses) . ' Psychiatry exit-exam courses (department ' . $deptId . ').');
    }
}
