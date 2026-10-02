<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OptometryCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Optometry';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Optometry',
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
            ['id' => 7840, 'code' => 'OPT-101', 'name' => 'Medical and Surgical Optometric Practice I-II', 'credit_hours' => 29],
            ['id' => 7841, 'code' => 'OPT-102', 'name' => 'Clinical Refraction Practice and Dispensing I-II', 'credit_hours' => 29],
            ['id' => 7842, 'code' => 'OPT-103', 'name' => 'Ocular Pharmacology', 'credit_hours' => 5],
            ['id' => 7843, 'code' => 'OPT-104', 'name' => 'Clinical Refraction II', 'credit_hours' => 8],
            ['id' => 7844, 'code' => 'OPT-105', 'name' => 'Ophthalmic Dispensing', 'credit_hours' => 6],
            ['id' => 7845, 'code' => 'OPT-106', 'name' => 'Pediatric Optometry', 'credit_hours' => 5],
            ['id' => 7846, 'code' => 'OPT-107', 'name' => 'Contact Lens', 'credit_hours' => 5],
            ['id' => 7847, 'code' => 'OPT-108', 'name' => 'Low Vision and Rehabilitation', 'credit_hours' => 5],
            ['id' => 7848, 'code' => 'OPT-109', 'name' => 'Binocular Vision', 'credit_hours' => 5],
            ['id' => 7849, 'code' => 'OPT-110', 'name' => 'Ocular Disease I-II', 'credit_hours' => 10],
            ['id' => 7850, 'code' => 'OPT-111', 'name' => 'Ophthalmic Diagnostics Procedures and Instrument I-II', 'credit_hours' => 10],
            ['id' => 7851, 'code' => 'OPT-112', 'name' => 'Ophthalmic Surgery and Operation Theatre', 'credit_hours' => 3],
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

        $this->command->info('Seeded ' . count($courses) . ' Optometry exit-exam courses (department ' . $deptId . ').');
    }
}

