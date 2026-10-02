<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BankingAndFinanceCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Banking and Finance';
        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Arts Degree in Banking and Finance',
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
            ['id' => 2400, 'code' => 'BNKF-101', 'name' => 'Principles of Accounting I', 'credit_hours' => 3],
            ['id' => 2401, 'code' => 'BNKF-102', 'name' => 'Cost and Management Accounting I', 'credit_hours' => 3],
            ['id' => 2402, 'code' => 'BNKF-103', 'name' => 'Economics I', 'credit_hours' => 3],
            ['id' => 2403, 'code' => 'BNKF-104', 'name' => 'Business Statistics I', 'credit_hours' => 3],
            ['id' => 2404, 'code' => 'BNKF-105', 'name' => 'Financial Mathematics', 'credit_hours' => 3],
            ['id' => 2405, 'code' => 'BNKF-106', 'name' => 'Principles of Marketing', 'credit_hours' => 3],
            ['id' => 2406, 'code' => 'BNKF-107', 'name' => 'Principles of Management', 'credit_hours' => 3],
            ['id' => 2407, 'code' => 'BNKF-108', 'name' => 'Development Economics II', 'credit_hours' => 3],
            ['id' => 2408, 'code' => 'BNKF-109', 'name' => 'Ethics and Professionalism', 'credit_hours' => 3],
            ['id' => 2409, 'code' => 'BNKF-110', 'name' => 'Financial Institutions and Markets', 'credit_hours' => 3],
            ['id' => 2410, 'code' => 'BNKF-111', 'name' => 'Public Finance', 'credit_hours' => 3],
            ['id' => 2411, 'code' => 'BNKF-112', 'name' => 'Banking Business', 'credit_hours' => 3],
            ['id' => 2412, 'code' => 'BNKF-113', 'name' => 'Investment Analysis and Portfolio Management', 'credit_hours' => 3],
            ['id' => 2413, 'code' => 'BNKF-114', 'name' => 'International Trade and Finance', 'credit_hours' => 3],
            ['id' => 2414, 'code' => 'BNKF-115', 'name' => 'Micro finance', 'credit_hours' => 3],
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

        $this->command->info('Seeded ' . count($courses) . ' Banking and Finance exit-exam courses (department ' . $deptId . ').');
    }
}
