<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BiomedicalEngineeringCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Biomedical Engineering';
        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Biomedical Engineering',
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
            ['id' => 2500, 'code' => 'BIOM-101', 'name' => 'Biomaterials', 'credit_hours' => 4],
            ['id' => 2501, 'code' => 'BIOM-102', 'name' => 'Biomechanics', 'credit_hours' => 4],
            ['id' => 2502, 'code' => 'BIOM-103', 'name' => 'Biofluid Mechanics', 'credit_hours' => 3],
            ['id' => 2503, 'code' => 'BIOM-104', 'name' => 'Biomedical Signal Processing', 'credit_hours' => 5],
            ['id' => 2504, 'code' => 'BIOM-105', 'name' => 'Biomedical Instrumentation', 'credit_hours' => 10],
            ['id' => 2505, 'code' => 'BIOM-106', 'name' => 'Biomedical Workshop Practice', 'credit_hours' => 4],
            ['id' => 2506, 'code' => 'BIOM-107', 'name' => 'Biomedical Imaging Systems', 'credit_hours' => 5],
            ['id' => 2507, 'code' => 'BIOM-108', 'name' => 'Biomedical Design', 'credit_hours' => 6],
            ['id' => 2508, 'code' => 'BIOM-109', 'name' => 'Healthcare Technology Management', 'credit_hours' => 5],
            ['id' => 2509, 'code' => 'BIOM-110', 'name' => 'Hospital Engineering', 'credit_hours' => 5],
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

        $this->command->info('Seeded ' . count($courses) . ' Biomedical Engineering exit-exam courses (department ' . $deptId . ').');
    }
}
