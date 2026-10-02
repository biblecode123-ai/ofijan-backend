<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AgriculturalEconomicsCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Agricultural Economics';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Agricultural Economics',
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
            ['id' => 7000, 'code' => 'AGEC-101', 'name' => 'Microeconomics I', 'credit_hours' => 3],
            ['id' => 7001, 'code' => 'AGEC-102', 'name' => 'Microeconomics II', 'credit_hours' => 3],
            ['id' => 7002, 'code' => 'AGEC-103', 'name' => 'Macroeconomics I', 'credit_hours' => 3],
            ['id' => 7003, 'code' => 'AGEC-104', 'name' => 'Macroeconomics II', 'credit_hours' => 3],
            ['id' => 7004, 'code' => 'AGEC-105', 'name' => 'Development Economics', 'credit_hours' => 3],
            ['id' => 7005, 'code' => 'AGEC-106', 'name' => 'Natural Resources and Environmental Economics', 'credit_hours' => 3],
            ['id' => 7006, 'code' => 'AGEC-107', 'name' => 'Econometrics', 'credit_hours' => 4],
            ['id' => 7007, 'code' => 'AGEC-108', 'name' => 'Operational Research', 'credit_hours' => 3],
            ['id' => 7008, 'code' => 'AGEC-109', 'name' => 'Research Methods in Agricultural Economics', 'credit_hours' => 3],
            ['id' => 7009, 'code' => 'AGEC-110', 'name' => 'International Agricultural Trade', 'credit_hours' => 3],
            ['id' => 7010, 'code' => 'AGEC-111', 'name' => 'Agricultural Marketing', 'credit_hours' => 3],
            ['id' => 7011, 'code' => 'AGEC-112', 'name' => 'Agricultural Project Planning and Analysis', 'credit_hours' => 3],
            ['id' => 7012, 'code' => 'AGEC-113', 'name' => 'Farming System and Livelihood Analysis', 'credit_hours' => 3],
            ['id' => 7013, 'code' => 'AGEC-114', 'name' => 'Farm Management', 'credit_hours' => 3],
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

        $this->command->info('Seeded ' . count($courses) . ' Agricultural Economics exit-exam courses (department ' . $deptId . ').');
    }
}
