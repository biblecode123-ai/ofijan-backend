<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ApparelAndFashionDesignCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Apparel & Fashion Design';
        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'BSc Degree in Apparel and Fashion Design',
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
            ['id' => 2100, 'code' => 'APFD-101', 'name' => 'Fashion Illustration (I and II)', 'credit_hours' => 6],
            ['id' => 2101, 'code' => 'APFD-102', 'name' => 'Elements and Principles of Design', 'credit_hours' => 3],
            ['id' => 2102, 'code' => 'APFD-103', 'name' => 'History of Fashion (I&II)', 'credit_hours' => 4],
            ['id' => 2103, 'code' => 'APFD-104', 'name' => 'Fashion forecasting', 'credit_hours' => 3],
            ['id' => 2104, 'code' => 'APFD-105', 'name' => 'Fashion Designing CAD(I & II)', 'credit_hours' => 6],
            ['id' => 2105, 'code' => 'APFD-106', 'name' => 'Pattern CAD', 'credit_hours' => 3],
            ['id' => 2106, 'code' => 'APFD-107', 'name' => 'Pattern Making (I,II, III)', 'credit_hours' => 12],
            ['id' => 2107, 'code' => 'APFD-108', 'name' => 'Garment Construction Techniques(I, II, &III)', 'credit_hours' => 10],
            ['id' => 2108, 'code' => 'APFD-109', 'name' => 'Apparel Machinery and Equipment', 'credit_hours' => 3],
            ['id' => 2109, 'code' => 'APFD-110', 'name' => 'Apparel Industry and Career Guidance', 'credit_hours' => 3],
            ['id' => 2110, 'code' => 'APFD-111', 'name' => 'Apparel production planning and control', 'credit_hours' => 4],
            ['id' => 2111, 'code' => 'APFD-112', 'name' => 'Apparel Merchandising', 'credit_hours' => 3],
            ['id' => 2112, 'code' => 'APFD-113', 'name' => 'Branding and E-marketing', 'credit_hours' => 3],
            ['id' => 2113, 'code' => 'APFD-114', 'name' => 'Consumer Behavior and Marketing', 'credit_hours' => 3],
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

        $this->command->info('Seeded ' . count($courses) . ' Apparel & Fashion Design exit-exam courses (department ' . $deptId . ').');
    }
}
