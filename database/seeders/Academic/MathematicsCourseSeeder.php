<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MathematicsCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Mathematics';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science (BSc) in Mathematics',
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
            ['id' => 5600, 'code' => 'MATH-101', 'name' => 'Calculus I', 'credit_hours' => 4],
            ['id' => 5601, 'code' => 'MATH-102', 'name' => 'Calculus II', 'credit_hours' => 4],
            ['id' => 5602, 'code' => 'MATH-103', 'name' => 'Calculus of Functions of Several Variables', 'credit_hours' => 4],
            ['id' => 5603, 'code' => 'MATH-104', 'name' => 'Calculus of Function of Complex Variables', 'credit_hours' => 4],
            ['id' => 5604, 'code' => 'MATH-105', 'name' => 'Numerical Analysis I', 'credit_hours' => 3],
            ['id' => 5605, 'code' => 'MATH-106', 'name' => 'Linear Optimization', 'credit_hours' => 3],
            ['id' => 5606, 'code' => 'MATH-107', 'name' => 'Mathematical Modeling', 'credit_hours' => 3],
            ['id' => 5607, 'code' => 'MATH-108', 'name' => 'Ordinary Differential Equations', 'credit_hours' => 4],
            ['id' => 5608, 'code' => 'MATH-109', 'name' => 'Partial Differential Equations', 'credit_hours' => 3],
            ['id' => 5609, 'code' => 'MATH-110', 'name' => 'Financial Mathematics I', 'credit_hours' => 3],
            ['id' => 5610, 'code' => 'MATH-111', 'name' => 'Modern Algebra I', 'credit_hours' => 3],
            ['id' => 5611, 'code' => 'MATH-112', 'name' => 'Linear Algebra I', 'credit_hours' => 3],
            ['id' => 5612, 'code' => 'MATH-113', 'name' => 'Number Theory', 'credit_hours' => 3],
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

        $this->command->info('Seeded ' . count($courses) . ' Mathematics exit-exam courses (department ' . $deptId . ').');
    }
}
