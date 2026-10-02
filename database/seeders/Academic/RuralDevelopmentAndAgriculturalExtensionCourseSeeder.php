<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RuralDevelopmentAndAgriculturalExtensionCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Rural Development and Agricultural Extension';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Rural Development and Agricultural Extension',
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
            ['id' => 8040, 'code' => 'RDAE 211', 'name' => 'Introduction to Rural Development', 'credit_hours' => 3],
            ['id' => 8041, 'code' => 'RDAE 411', 'name' => 'Rural Livelihoods and Social Welfare', 'credit_hours' => 3],
            ['id' => 8042, 'code' => 'RDAE 421', 'name' => 'Gender and Youth in Rural Development', 'credit_hours' => 3],
            ['id' => 8043, 'code' => 'RDAE 432', 'name' => 'Rural Development Policies and Strategies', 'credit_hours' => 3],
            ['id' => 8044, 'code' => 'RDAE 431', 'name' => 'Environment and Sustainable Development', 'credit_hours' => 3],
            ['id' => 8045, 'code' => 'RDAE 221', 'name' => 'Introduction to Agricultural extension', 'credit_hours' => 3],
            ['id' => 8046, 'code' => 'RDAE 222', 'name' => 'Extension Program Planning, Monitoring and Evaluation', 'credit_hours' => 3],
            ['id' => 8047, 'code' => 'RDAE 311', 'name' => 'Communication for Rural Innovation', 'credit_hours' => 3],
            ['id' => 8048, 'code' => 'RDAE 331', 'name' => 'Agricultural Knowledge and Information System', 'credit_hours' => 3],
            ['id' => 8049, 'code' => 'RDAE 332', 'name' => 'Training for Capacity Development', 'credit_hours' => 2],
            ['id' => 8050, 'code' => 'RDAE 232', 'name' => 'Agricultural and Rural Innovation Systems', 'credit_hours' => 2],
            ['id' => 8051, 'code' => 'RDAE 322', 'name' => 'Participatory Approaches and Methods for Rural Innovation', 'credit_hours' => 2],
            ['id' => 8052, 'code' => 'RDAE 321', 'name' => 'Adult Learning and Audio-Visual Techniques', 'credit_hours' => 3],
            ['id' => 8053, 'code' => 'RDAE 442', 'name' => 'Rural Organizations and Cooperatives', 'credit_hours' => 3],
            ['id' => 8054, 'code' => 'RDAE 361', 'name' => 'Research Method for Social Sciences', 'credit_hours' => 3],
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

        $this->command->info('Seeded ' . count($courses) . ' Rural Development and Agricultural Extension exit-exam courses (department ' . $deptId . ').');
    }
}
