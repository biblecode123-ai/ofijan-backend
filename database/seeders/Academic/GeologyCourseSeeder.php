<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GeologyCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Geology';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science in Geology',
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
            ['id' => 4400, 'code' => 'GEOL-101', 'name' => 'Paleontology', 'credit_hours' => 2],
            ['id' => 4401, 'code' => 'GEOL-102', 'name' => 'Stratigraphy & Earth History', 'credit_hours' => 3],
            ['id' => 4402, 'code' => 'GEOL-103', 'name' => 'Crystallography & Mineral optics', 'credit_hours' => 2],
            ['id' => 4403, 'code' => 'GEOL-104', 'name' => 'Mineralogy', 'credit_hours' => 2],
            ['id' => 4404, 'code' => 'GEOL-105', 'name' => 'Structural Geology', 'credit_hours' => 3],
            ['id' => 4405, 'code' => 'GEOL-106', 'name' => 'Sedimentary Petrology', 'credit_hours' => 2],
            ['id' => 4406, 'code' => 'GEOL-107', 'name' => 'Igneous Petrology', 'credit_hours' => 2],
            ['id' => 4407, 'code' => 'GEOL-108', 'name' => 'Metamorphic Petrology', 'credit_hours' => 2],
            ['id' => 4408, 'code' => 'GEOL-109', 'name' => 'Mapping Techniques and Report Writing', 'credit_hours' => 3],
            ['id' => 4409, 'code' => 'GEOL-110', 'name' => 'Geology of Ethiopia', 'credit_hours' => 3],
            ['id' => 4410, 'code' => 'GEOL-111', 'name' => 'Geochemistry', 'credit_hours' => 3],
            ['id' => 4411, 'code' => 'GEOL-112', 'name' => 'Geophysics', 'credit_hours' => 3],
            ['id' => 4412, 'code' => 'GEOL-113', 'name' => 'Principles of Hydrogeology', 'credit_hours' => 3],
            ['id' => 4413, 'code' => 'GEOL-114', 'name' => 'Engineering Geology', 'credit_hours' => 3],
            ['id' => 4414, 'code' => 'GEOL-115', 'name' => 'Economic Geology', 'credit_hours' => 3],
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

        $this->command->info('Seeded ' . count($courses) . ' Geology exit-exam courses (department ' . $deptId . ').');
    }
}
