<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TextileChemicalProcessEngineeringCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Textile Chemical Process Engineering';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Textile Chemical Process Engineering (TCPE)',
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
            ['id' => 6400, 'code' => 'TCPE-101', 'name' => 'Polymer science', 'credit_hours' => 4],
            ['id' => 6401, 'code' => 'TCPE-102', 'name' => 'Textile fibers', 'credit_hours' => 6],
            ['id' => 6402, 'code' => 'TCPE-103', 'name' => 'Textile manufacturing', 'credit_hours' => 6],
            ['id' => 6403, 'code' => 'TCPE-104', 'name' => 'Technical textiles', 'credit_hours' => 4],
            ['id' => 6404, 'code' => 'TCPE-105', 'name' => 'Textile pre-treatment', 'credit_hours' => 4],
            ['id' => 6405, 'code' => 'TCPE-106', 'name' => 'Dyeing of natural fibers', 'credit_hours' => 4],
            ['id' => 6406, 'code' => 'TCPE-107', 'name' => 'Dyeing of man-made fibers and blends', 'credit_hours' => 4],
            ['id' => 6407, 'code' => 'TCPE-108', 'name' => 'Dyes and auxiliaries', 'credit_hours' => 6],
            ['id' => 6408, 'code' => 'TCPE-109', 'name' => 'Textile printing technology', 'credit_hours' => 5],
            ['id' => 6409, 'code' => 'TCPE-110', 'name' => 'Textile finishing technology', 'credit_hours' => 5],
            ['id' => 6410, 'code' => 'TCPE-111', 'name' => 'Wet processing machine design and maintenance', 'credit_hours' => 4],
            ['id' => 6411, 'code' => 'TCPE-112', 'name' => 'Textile testing and quality control', 'credit_hours' => 6],
            ['id' => 6412, 'code' => 'TCPE-113', 'name' => 'Colour measurement and communication', 'credit_hours' => 5],
            ['id' => 6413, 'code' => 'TCPE-114', 'name' => 'Environmental engineering in textiles', 'credit_hours' => 5],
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

        $this->command->info('Seeded ' . count($courses) . ' Textile Chemical Process Engineering exit-exam courses (department ' . $deptId . ').');
    }
}
