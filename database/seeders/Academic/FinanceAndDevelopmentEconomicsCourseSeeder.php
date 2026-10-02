<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FinanceAndDevelopmentEconomicsCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Finance and Development Economics';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Arts in Finance and Development Economics',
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
            ['id' => 3900, 'code' => 'FDEC-101', 'name' => 'Microeconomics I', 'credit_hours' => 3],
            ['id' => 3901, 'code' => 'FDEC-102', 'name' => 'Microeconomics II', 'credit_hours' => 4],
            ['id' => 3902, 'code' => 'FDEC-103', 'name' => 'Macroeconomics I', 'credit_hours' => 4],
            ['id' => 3903, 'code' => 'FDEC-104', 'name' => 'Macroeconomics II', 'credit_hours' => 3],
            ['id' => 3904, 'code' => 'FDEC-105', 'name' => 'Calculus for Economics & Finance', 'credit_hours' => 3],
            ['id' => 3905, 'code' => 'FDEC-106', 'name' => 'Linear Algebra for Economics & Finance', 'credit_hours' => 3],
            ['id' => 3906, 'code' => 'FDEC-107', 'name' => 'Econometrics I', 'credit_hours' => 3],
            ['id' => 3907, 'code' => 'FDEC-108', 'name' => 'Econometrics II', 'credit_hours' => 3],
            ['id' => 3908, 'code' => 'FDEC-109', 'name' => 'Principle of Accounting I', 'credit_hours' => 3],
            ['id' => 3909, 'code' => 'FDEC-110', 'name' => 'Principle of Accounting II', 'credit_hours' => 3],
            ['id' => 3910, 'code' => 'FDEC-111', 'name' => 'Financial Management I', 'credit_hours' => 3],
            ['id' => 3911, 'code' => 'FDEC-112', 'name' => 'Financial Management II', 'credit_hours' => 2],
            ['id' => 3912, 'code' => 'FDEC-113', 'name' => 'Development Economics I', 'credit_hours' => 3],
            ['id' => 3913, 'code' => 'FDEC-114', 'name' => 'Development Economics II', 'credit_hours' => 3],
            ['id' => 3914, 'code' => 'FDEC-115', 'name' => 'Public Finance', 'credit_hours' => 3],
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

        $this->command->info('Seeded ' . count($courses) . ' Finance and Development Economics exit-exam courses (department ' . $deptId . ').');
    }
}
