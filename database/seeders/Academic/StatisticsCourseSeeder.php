<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StatisticsCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Statistics';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Statistics',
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
            ['id' => 6300, 'code' => 'STAT-101', 'name' => 'Basic Statistics', 'credit_hours' => 3],
            ['id' => 6301, 'code' => 'STAT-102', 'name' => 'Statistical Methods', 'credit_hours' => 4],
            ['id' => 6302, 'code' => 'STAT-103', 'name' => 'Statistical Computing I', 'credit_hours' => 3],
            ['id' => 6303, 'code' => 'STAT-104', 'name' => 'Statistical Computing II', 'credit_hours' => 3],
            ['id' => 6304, 'code' => 'STAT-105', 'name' => 'Research Method and Sample Survey Practice', 'credit_hours' => 3],
            ['id' => 6305, 'code' => 'STAT-106', 'name' => 'Regression Analysis', 'credit_hours' => 3],
            ['id' => 6306, 'code' => 'STAT-107', 'name' => 'Time Series Analysis', 'credit_hours' => 4],
            ['id' => 6307, 'code' => 'STAT-108', 'name' => 'Design and Analysis of Experiments', 'credit_hours' => 4],
            ['id' => 6308, 'code' => 'STAT-109', 'name' => 'Categorical Data Analysis', 'credit_hours' => 3],
            ['id' => 6309, 'code' => 'STAT-110', 'name' => 'Statistical Quality Control', 'credit_hours' => 3],
            ['id' => 6310, 'code' => 'STAT-111', 'name' => 'Statistical Theory of Distribution', 'credit_hours' => 3],
            ['id' => 6311, 'code' => 'STAT-112', 'name' => 'Statistical Inference', 'credit_hours' => 3],
            ['id' => 6312, 'code' => 'STAT-113', 'name' => 'Demography', 'credit_hours' => 3],
            ['id' => 6313, 'code' => 'STAT-114', 'name' => 'Social and Economic Statistics', 'credit_hours' => 3],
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

        $this->command->info('Seeded ' . count($courses) . ' Statistics exit-exam courses (department ' . $deptId . ').');
    }
}
