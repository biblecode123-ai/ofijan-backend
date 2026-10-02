<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MedicalLaboratoryCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Medical Laboratory';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Medical Laboratory Sciences',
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
            ['id' => 7520, 'code' => 'MLS-101', 'name' => 'Molecular Biology and Applied Genetics', 'credit_hours' => 8],
            ['id' => 7521, 'code' => 'MLS-102', 'name' => 'Basic to Medical Laboratory Sciences', 'credit_hours' => 12],
            ['id' => 7522, 'code' => 'MLS-103', 'name' => 'Immunology and serology', 'credit_hours' => 10],
            ['id' => 7523, 'code' => 'MLS-104', 'name' => 'Hematology and Immunohematology', 'credit_hours' => 19],
            ['id' => 7524, 'code' => 'MLS-105', 'name' => 'Histopathology', 'credit_hours' => 3],
            ['id' => 7525, 'code' => 'MLS-106', 'name' => 'Medical Parasitology and Vector Biology', 'credit_hours' => 17],
            ['id' => 7526, 'code' => 'MLS-107', 'name' => 'Medical Bacteriology and Public Health Microbiology', 'credit_hours' => 17],
            ['id' => 7527, 'code' => 'MLS-108', 'name' => 'Medical Virology', 'credit_hours' => 5],
            ['id' => 7528, 'code' => 'MLS-109', 'name' => 'Medical Mycology', 'credit_hours' => 3],
            ['id' => 7529, 'code' => 'MLS-110', 'name' => 'Clinical Chemistry and Toxin Analysis', 'credit_hours' => 17],
            ['id' => 7530, 'code' => 'MLS-111', 'name' => 'Urine and Body Fluid Analysis', 'credit_hours' => 7],
            ['id' => 7531, 'code' => 'MLS-112', 'name' => 'Quality Assurance in Medical Laboratory', 'credit_hours' => 3],
            ['id' => 7532, 'code' => 'MLS-113', 'name' => 'Health Laboratory Management', 'credit_hours' => 3],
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

        $this->command->info('Seeded ' . count($courses) . ' Medical Laboratory exit-exam courses (department ' . $deptId . ').');
    }
}
