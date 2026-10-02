<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InformationScienceCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Information Science';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Information Science',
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
            ['id' => 4900, 'code' => 'ISCI-101', 'name' => 'Introduction to Information Science', 'credit_hours' => 3],
            ['id' => 4901, 'code' => 'ISCI-102', 'name' => 'Information Storage & Retrieval system', 'credit_hours' => 3],
            ['id' => 4902, 'code' => 'ISCI-103', 'name' => 'Fundamental of Programming I', 'credit_hours' => 3],
            ['id' => 4903, 'code' => 'ISCI-104', 'name' => 'Fundamental of Programming II', 'credit_hours' => 3],
            ['id' => 4904, 'code' => 'ISCI-105', 'name' => 'Visual Basic Programming', 'credit_hours' => 3],
            ['id' => 4905, 'code' => 'ISCI-106', 'name' => 'Internet Programming', 'credit_hours' => 3],
            ['id' => 4906, 'code' => 'ISCI-107', 'name' => 'Fundamentals of database', 'credit_hours' => 3],
            ['id' => 4907, 'code' => 'ISCI-108', 'name' => 'Data Communication and Networking', 'credit_hours' => 3],
            ['id' => 4908, 'code' => 'ISCI-109', 'name' => 'Knowledge Organization and management', 'credit_hours' => 4],
            ['id' => 4909, 'code' => 'ISCI-110', 'name' => 'Automation of library and Information Systems', 'credit_hours' => 3],
            ['id' => 4910, 'code' => 'ISCI-111', 'name' => 'Multimedia System', 'credit_hours' => 3],
            ['id' => 4911, 'code' => 'ISCI-112', 'name' => 'Scholarly Communication', 'credit_hours' => 2],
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

        $this->command->info('Seeded ' . count($courses) . ' Information Science exit-exam courses (department ' . $deptId . ').');
    }
}
