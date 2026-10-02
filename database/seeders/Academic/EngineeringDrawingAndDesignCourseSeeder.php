<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EngineeringDrawingAndDesignCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Engineering Drawing & Design';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Education in Engineering Drawing & Design',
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
            ['id' => 3700, 'code' => 'EGD-101', 'name' => 'Engineering Drawing I', 'credit_hours' => 3],
            ['id' => 3701, 'code' => 'EGD-102', 'name' => 'Engineering Drawing II', 'credit_hours' => 3],
            ['id' => 3702, 'code' => 'EGD-103', 'name' => 'Pattern development', 'credit_hours' => 3],
            ['id' => 3703, 'code' => 'EGD-104', 'name' => 'Machine Drawing', 'credit_hours' => 3],
            ['id' => 3704, 'code' => 'EGD-105', 'name' => 'Building construction and working drawing', 'credit_hours' => 3],
            ['id' => 3705, 'code' => 'EGD-106', 'name' => 'Psychological Foundation of learning and development', 'credit_hours' => 3],
            ['id' => 3706, 'code' => 'EGD-107', 'name' => 'Teaching Technical Drawing I', 'credit_hours' => 2],
            ['id' => 3707, 'code' => 'EGD-108', 'name' => 'Teaching Technical Drawing II', 'credit_hours' => 2],
            ['id' => 3708, 'code' => 'EGD-109', 'name' => 'Assessment and Evaluation of Learning', 'credit_hours' => 3],
            ['id' => 3709, 'code' => 'EGD-110', 'name' => 'Engineering material', 'credit_hours' => 3],
            ['id' => 3710, 'code' => 'EGD-111', 'name' => 'Machine Design', 'credit_hours' => 2],
            ['id' => 3711, 'code' => 'EGD-112', 'name' => 'Strength of Materials', 'credit_hours' => 3],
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

        $this->command->info('Seeded ' . count($courses) . ' Engineering Drawing & Design exit-exam courses (department ' . $deptId . ').');
    }
}
