<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HealthInformaticsCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Health Informatics';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Health Informatics',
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
            ['id' => 7360, 'code' => 'HEIN3024', 'name' => 'eHealth', 'credit_hours' => 4],
            ['id' => 7361, 'code' => 'HEIN3023', 'name' => 'Routine Health Information System', 'credit_hours' => 4],
            ['id' => 7362, 'code' => 'HEIN2071', 'name' => 'System analysis and design', 'credit_hours' => 4],
            ['id' => 7363, 'code' => 'HEIN2072', 'name' => 'Computer maintenance and troubleshooting', 'credit_hours' => 3],
            ['id' => 7364, 'code' => 'HEIN3073', 'name' => 'Health Informatics project management', 'credit_hours' => 3],
            ['id' => 7365, 'code' => 'HEIN2041', 'name' => 'Fundamental of programming', 'credit_hours' => 3],
            ['id' => 7366, 'code' => 'HEIN3042', 'name' => 'Object oriented programming', 'credit_hours' => 3],
            ['id' => 7367, 'code' => 'HEIN3062', 'name' => 'Advanced database management and administration', 'credit_hours' => 3],
            ['id' => 7368, 'code' => 'HEIN4113', 'name' => 'System and network configuration and administration', 'credit_hours' => 3],
            ['id' => 7369, 'code' => 'HEIN3132', 'name' => 'Mobile Computing', 'credit_hours' => 3],
            ['id' => 7370, 'code' => 'HEIN3151', 'name' => 'Health Informatics professional ethics', 'credit_hours' => 2],
            ['id' => 7371, 'code' => 'HEIN4122', 'name' => 'Advanced web programming', 'credit_hours' => 3],
            ['id' => 7372, 'code' => 'HEIN3082', 'name' => 'GIS and disease mapping', 'credit_hours' => 3],
            ['id' => 7373, 'code' => 'HEIN4084', 'name' => 'Health Data analytics', 'credit_hours' => 3],
            ['id' => 7374, 'code' => 'HEIN4034', 'name' => 'Monitoring and Evaluation', 'credit_hours' => 3],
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

        $this->command->info('Seeded ' . count($courses) . ' Health Informatics exit-exam courses (department ' . $deptId . ').');
    }
}
