<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TextileApparealMerchandizingCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Textile & Apparel Merchandizing';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Textile and Apparel Merchandising',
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
            ['id' => 8200, 'code' => 'TPEG2061', 'name' => 'Textile Fibre', 'credit_hours' => 3],
            ['id' => 8201, 'code' => 'TENG2061', 'name' => 'Yarn Manufacturing Technology', 'credit_hours' => 4],
            ['id' => 8202, 'code' => 'TENG2062', 'name' => 'Fabric Manufacturing Technology', 'credit_hours' => 4],
            ['id' => 8203, 'code' => 'TPEG3061', 'name' => 'Fabric Processing Technology', 'credit_hours' => 3],
            ['id' => 8204, 'code' => 'GENG2072', 'name' => 'Apparel Production I', 'credit_hours' => 5],
            ['id' => 8205, 'code' => 'GENG3071', 'name' => 'Apparel Production II', 'credit_hours' => 5],
            ['id' => 8206, 'code' => 'TAMR3131', 'name' => 'Quality management system', 'credit_hours' => 4],
            ['id' => 8207, 'code' => 'TAMR3121', 'name' => 'Production planning and control', 'credit_hours' => 4],
            ['id' => 8208, 'code' => 'TAMR3123', 'name' => 'Product development and costing', 'credit_hours' => 5],
            ['id' => 8209, 'code' => 'TAMR2111', 'name' => 'Introduction to Merchandising', 'credit_hours' => 3],
            ['id' => 8210, 'code' => 'TAMR4113', 'name' => 'Merchandise planning and Control', 'credit_hours' => 4],
            ['id' => 8211, 'code' => 'TAMR2112', 'name' => 'Merchandising strategy', 'credit_hours' => 4],
            ['id' => 8212, 'code' => 'TAMR4143', 'name' => 'Consumer behavior', 'credit_hours' => 4],
            ['id' => 8213, 'code' => 'TAMR2114', 'name' => 'Fashion Communication and Branding', 'credit_hours' => 4],
            ['id' => 8214, 'code' => 'TAMR3161', 'name' => 'International Trade and documentation', 'credit_hours' => 4],
            ['id' => 8215, 'code' => 'TAMR2162', 'name' => 'Global Sourcing in Textile and Apparel Business', 'credit_hours' => 3],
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

        $this->command->info('Seeded ' . count($courses) . ' Textile & Apparel Merchandizing exit-exam courses (department ' . $deptId . ').');
    }
}
