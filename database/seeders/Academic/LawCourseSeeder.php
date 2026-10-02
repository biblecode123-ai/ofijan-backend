<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LawCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Law';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor Degree in Law (LL.B)',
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
            ['id' => 5200, 'code' => 'LAWS-101', 'name' => 'Law of Successions', 'credit_hours' => 3],
            ['id' => 5201, 'code' => 'LAWS-102', 'name' => 'Family Law', 'credit_hours' => 3],
            ['id' => 5202, 'code' => 'LAWS-103', 'name' => 'Law of Contracts', 'credit_hours' => 6],
            ['id' => 5203, 'code' => 'LAWS-104', 'name' => 'Law of Extra-contractual Liabilities', 'credit_hours' => 3],
            ['id' => 5204, 'code' => 'LAWS-105', 'name' => 'General Property Law', 'credit_hours' => 4],
            ['id' => 5205, 'code' => 'LAWS-106', 'name' => 'Law of Traders & Business Organization', 'credit_hours' => 5],
            ['id' => 5206, 'code' => 'LAWS-107', 'name' => 'Constitutional Law', 'credit_hours' => 4],
            ['id' => 5207, 'code' => 'LAWS-108', 'name' => 'Criminal Law', 'credit_hours' => 6],
            ['id' => 5208, 'code' => 'LAWS-109', 'name' => 'Tax Law', 'credit_hours' => 5],
            ['id' => 5209, 'code' => 'LAWS-110', 'name' => 'Public International Law', 'credit_hours' => 5],
            ['id' => 5210, 'code' => 'LAWS-111', 'name' => 'Human Rights Law', 'credit_hours' => 4],
            ['id' => 5211, 'code' => 'LAWS-112', 'name' => 'Law of Civil Procedure', 'credit_hours' => 6],
            ['id' => 5212, 'code' => 'LAWS-113', 'name' => 'Law of Criminal Procedure', 'credit_hours' => 3],
            ['id' => 5213, 'code' => 'LAWS-114', 'name' => 'Law of evidence', 'credit_hours' => 3],
            ['id' => 5214, 'code' => 'LAWS-115', 'name' => 'Employment Law', 'credit_hours' => 4],
            ['id' => 5215, 'code' => 'LAWS-116', 'name' => 'Legal Ethics', 'credit_hours' => 3],
            ['id' => 5216, 'code' => 'LAWS-117', 'name' => 'Jurisprudence', 'credit_hours' => 3],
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

        $this->command->info('Seeded ' . count($courses) . ' Law exit-exam courses (department ' . $deptId . ').');
    }
}
