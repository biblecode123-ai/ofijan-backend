<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VeterinaryLaboratoryTechnologyCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Veterinary Laboratory Technology';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Veterinary Laboratory Technology',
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
            ['id' => 8280, 'code' => 'VELT2034', 'name' => 'Laboratory and quality management system', 'credit_hours' => 2],
            ['id' => 8281, 'code' => 'VELT2032', 'name' => 'Laboratory Instrumentation', 'credit_hours' => 3],
            ['id' => 8282, 'code' => 'VELT2033', 'name' => 'Introduction to veterinary laboratory and Biosafety', 'credit_hours' => 2],
            ['id' => 8283, 'code' => 'VELT3081', 'name' => 'Diagnostic veterinary Helminthology', 'credit_hours' => 3],
            ['id' => 8284, 'code' => 'VELT3082', 'name' => 'Diagnostic veterinary Protozoology', 'credit_hours' => 3],
            ['id' => 8285, 'code' => 'VELT3083', 'name' => 'Diagnostic Veterinary Entomology', 'credit_hours' => 2],
            ['id' => 8286, 'code' => 'VELT3091', 'name' => 'Diagnostic Veterinary bacteriology & mycology', 'credit_hours' => 4],
            ['id' => 8287, 'code' => 'VELT3092', 'name' => 'Diagnostic Veterinary Virology', 'credit_hours' => 3],
            ['id' => 8288, 'code' => 'VELT3093', 'name' => 'Diagnostic Veterinary Immunology', 'credit_hours' => 2],
            ['id' => 8289, 'code' => 'VELT3102', 'name' => 'Veterinary Histopathology and immunohistochemistry', 'credit_hours' => 3],
            ['id' => 8290, 'code' => 'VELT3103', 'name' => 'Veterinary Clinical Pathology', 'credit_hours' => 4],
            ['id' => 8291, 'code' => 'VELT4141', 'name' => 'Techniques in food safety and zoonosis', 'credit_hours' => 3],
            ['id' => 8292, 'code' => 'VELT3112', 'name' => 'Analytical toxicology', 'credit_hours' => 2],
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

        $this->command->info('Seeded ' . count($courses) . ' Veterinary Laboratory Technology exit-exam courses (department ' . $deptId . ').');
    }
}
