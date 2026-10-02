<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JournalismAndCommunicationCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Journalism and Communication';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'BA in Journalism and Communication',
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
            ['id' => 5100, 'code' => 'JCOM-101', 'name' => 'Development Journalism', 'credit_hours' => 3],
            ['id' => 5101, 'code' => 'JCOM-102', 'name' => 'Media and information literacy', 'credit_hours' => 3],
            ['id' => 5102, 'code' => 'JCOM-103', 'name' => 'News Writing and Reporting for Print', 'credit_hours' => 3],
            ['id' => 5103, 'code' => 'JCOM-104', 'name' => 'Investigative Journalism', 'credit_hours' => 3],
            ['id' => 5104, 'code' => 'JCOM-105', 'name' => 'Feature Writing', 'credit_hours' => 3],
            ['id' => 5105, 'code' => 'JCOM-106', 'name' => 'Broadcast News Writing and Reporting', 'credit_hours' => 3],
            ['id' => 5106, 'code' => 'JCOM-107', 'name' => 'Intercultural Communication', 'credit_hours' => 3],
            ['id' => 5107, 'code' => 'JCOM-108', 'name' => 'Communication Theories', 'credit_hours' => 3],
            ['id' => 5108, 'code' => 'JCOM-109', 'name' => 'International Communication', 'credit_hours' => 3],
            ['id' => 5109, 'code' => 'JCOM-110', 'name' => 'Communication and Conflict Management', 'credit_hours' => 3],
            ['id' => 5110, 'code' => 'JCOM-111', 'name' => 'Introduction to Public Relations', 'credit_hours' => 3],
            ['id' => 5111, 'code' => 'JCOM-112', 'name' => 'Advertising and Social Marketing', 'credit_hours' => 3],
            ['id' => 5112, 'code' => 'JCOM-113', 'name' => 'Media Translation', 'credit_hours' => 3],
            ['id' => 5113, 'code' => 'JCOM-114', 'name' => 'Media Law and Ethics', 'credit_hours' => 3],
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

        $this->command->info('Seeded ' . count($courses) . ' Journalism and Communication exit-exam courses (department ' . $deptId . ').');
    }
}
