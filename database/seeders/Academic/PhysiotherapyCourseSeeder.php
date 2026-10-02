<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PhysiotherapyCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Physiotherapy';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Physiotherapy',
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
            ['id' => 7960, 'code' => 'PHY-101', 'name' => 'Introduction to Physiotherapy', 'credit_hours' => 2],
            ['id' => 7961, 'code' => 'PHY-102', 'name' => 'Fundamentals of Physiotherapy', 'credit_hours' => 8],
            ['id' => 7962, 'code' => 'PHY-103', 'name' => 'Scientific Foundation of Physiotherapy I', 'credit_hours' => 13],
            ['id' => 7963, 'code' => 'PHY-104', 'name' => 'Disability Inclusion and Community Rehabilitation', 'credit_hours' => 1],
            ['id' => 7964, 'code' => 'PHY-105', 'name' => 'Scientific Foundation of Physiotherapy II', 'credit_hours' => 5],
            ['id' => 7965, 'code' => 'PHY-106', 'name' => 'Musculoskeletal Physiotherapy I', 'credit_hours' => 8],
            ['id' => 7966, 'code' => 'PHY-107', 'name' => 'Musculoskeletal Physiotherapy II', 'credit_hours' => 10],
            ['id' => 7967, 'code' => 'PHY-108', 'name' => 'Kinesiology', 'credit_hours' => 4],
            ['id' => 7968, 'code' => 'PHY-109', 'name' => 'Paediatrics Rehabilitation', 'credit_hours' => 11],
            ['id' => 7969, 'code' => 'PHY-110', 'name' => 'Physiotherapy in Trauma and Orthopedics', 'credit_hours' => 5],
            ['id' => 7970, 'code' => 'PHY-111', 'name' => 'Advanced Physiotherapy Care', 'credit_hours' => 2],
            ['id' => 7971, 'code' => 'PHY-112', 'name' => 'Neurological Rehabilitation', 'credit_hours' => 10],
            ['id' => 7972, 'code' => 'PHY-113', 'name' => 'Cardiopulmonary Rehabilitation', 'credit_hours' => 6],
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

        $this->command->info('Seeded ' . count($courses) . ' Physiotherapy exit-exam courses (department ' . $deptId . ').');
    }
}
