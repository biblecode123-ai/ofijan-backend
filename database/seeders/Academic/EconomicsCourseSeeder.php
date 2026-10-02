<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EconomicsCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Economics';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Arts Degree in Economics',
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
            ['id' => 3400, 'code' => 'ECON-101', 'name' => 'Microeconomics I', 'credit_hours' => 3],
            ['id' => 3401, 'code' => 'ECON-102', 'name' => 'Microeconomics II', 'credit_hours' => 3],
            ['id' => 3402, 'code' => 'ECON-103', 'name' => 'Development planning & project analysis II', 'credit_hours' => 3],
            ['id' => 3403, 'code' => 'ECON-104', 'name' => 'Macroeconomics I', 'credit_hours' => 3],
            ['id' => 3404, 'code' => 'ECON-105', 'name' => 'Macroeconomics II', 'credit_hours' => 3],
            ['id' => 3405, 'code' => 'ECON-106', 'name' => 'Development economics I', 'credit_hours' => 3],
            ['id' => 3406, 'code' => 'ECON-107', 'name' => 'Development economics II', 'credit_hours' => 3],
            ['id' => 3407, 'code' => 'ECON-108', 'name' => 'International economics I', 'credit_hours' => 3],
            ['id' => 3408, 'code' => 'ECON-109', 'name' => 'International economics II', 'credit_hours' => 3],
            ['id' => 3409, 'code' => 'ECON-110', 'name' => 'Monetary economics', 'credit_hours' => 3],
            ['id' => 3410, 'code' => 'ECON-111', 'name' => 'Mathematical economics', 'credit_hours' => 3],
            ['id' => 3411, 'code' => 'ECON-112', 'name' => 'Econometrics I', 'credit_hours' => 3],
            ['id' => 3412, 'code' => 'ECON-113', 'name' => 'Econometrics II', 'credit_hours' => 3],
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

        $this->command->info('Seeded ' . count($courses) . ' Economics exit-exam courses (department ' . $deptId . ').');
    }
}
