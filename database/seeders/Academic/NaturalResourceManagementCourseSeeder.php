<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NaturalResourceManagementCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Natural Resource Management';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Natural Resource Management',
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
            ['id' => 7800, 'code' => 'NARM 212', 'name' => 'Integrated Soil Fertility Management', 'credit_hours' => 3],
            ['id' => 7801, 'code' => 'NARM 362', 'name' => 'Soil and Water Management', 'credit_hours' => 3],
            ['id' => 7802, 'code' => 'NARM 411', 'name' => 'Integrated Watershed Management', 'credit_hours' => 3],
            ['id' => 7803, 'code' => 'NARM 412', 'name' => 'Land Evaluation and Land use Planning', 'credit_hours' => 3],
            ['id' => 7804, 'code' => 'NARM 372', 'name' => 'Water Resource Planning, Development and Management', 'credit_hours' => 3],
            ['id' => 7805, 'code' => 'NARM 332', 'name' => 'Limnology and Wetland Management', 'credit_hours' => 2],
            ['id' => 7806, 'code' => 'NARM 231', 'name' => 'Nursery Establishment and Plantation Management', 'credit_hours' => 3],
            ['id' => 7807, 'code' => 'NARM 351', 'name' => 'Sustainable Forest Management', 'credit_hours' => 3],
            ['id' => 7808, 'code' => 'NARM 471', 'name' => 'Agro-forestry System and Practice', 'credit_hours' => 3],
            ['id' => 7809, 'code' => 'NARM 311', 'name' => 'Wildlife Ecology and Management', 'credit_hours' => 2],
            ['id' => 7810, 'code' => 'NARM 222', 'name' => 'Biodiversity Conservation and Management', 'credit_hours' => 3],
            ['id' => 7811, 'code' => 'NARM 331', 'name' => 'Climate Change Adaptation and Mitigation', 'credit_hours' => 2],
            ['id' => 7812, 'code' => 'NARM 312', 'name' => 'Energy and Environment', 'credit_hours' => 3],
            ['id' => 7813, 'code' => 'NARM 451', 'name' => 'Natural Resource Policy and Law', 'credit_hours' => 2],
            ['id' => 7814, 'code' => 'NARM 422', 'name' => 'Environmental and Social Impact Assessment', 'credit_hours' => 3],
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

        $this->command->info('Seeded ' . count($courses) . ' Natural Resource Management exit-exam courses (department ' . $deptId . ').');
    }
}
