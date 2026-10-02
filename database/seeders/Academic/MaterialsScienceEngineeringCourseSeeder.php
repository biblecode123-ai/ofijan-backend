<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MaterialsScienceEngineeringCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Materials Science and Engineering';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science in Materials Science and Engineering',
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
            ['id' => 7480, 'code' => 'MSE-101', 'name' => 'Fundamentals of Materials science and Engineering', 'credit_hours' => 3],
            ['id' => 7481, 'code' => 'MSE-102', 'name' => 'Thermodynamics of Materials', 'credit_hours' => 3],
            ['id' => 7482, 'code' => 'MSE-103', 'name' => 'Crystal Structures of Materials', 'credit_hours' => 3],
            ['id' => 7483, 'code' => 'MSE-104', 'name' => 'Solid State Physics for Materials', 'credit_hours' => 3],
            ['id' => 7484, 'code' => 'MSE-105', 'name' => 'Fundamentals of Semiconductors', 'credit_hours' => 3],
            ['id' => 7485, 'code' => 'MSE-106', 'name' => 'Fundamentals of Metallurgy', 'credit_hours' => 3],
            ['id' => 7486, 'code' => 'MSE-107', 'name' => 'Principle of Extractive Metallurgy', 'credit_hours' => 3],
            ['id' => 7487, 'code' => 'MSE-108', 'name' => 'Metal Processing with Lab', 'credit_hours' => 2],
            ['id' => 7488, 'code' => 'MSE-109', 'name' => 'Fundamentals of Ceramics', 'credit_hours' => 3],
            ['id' => 7489, 'code' => 'MSE-110', 'name' => 'Glasses and Glass-Ceramics', 'credit_hours' => 3],
            ['id' => 7490, 'code' => 'MSE-111', 'name' => 'Ceramic Processing with Lab', 'credit_hours' => 3],
            ['id' => 7491, 'code' => 'MSE-112', 'name' => 'Fundamentals of Polymers', 'credit_hours' => 3],
            ['id' => 7492, 'code' => 'MSE-113', 'name' => 'Polymer Processing with Lab', 'credit_hours' => 3],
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

        $this->command->info('Seeded ' . count($courses) . ' Materials Science and Engineering exit-exam courses (department ' . $deptId . ').');
    }
}
