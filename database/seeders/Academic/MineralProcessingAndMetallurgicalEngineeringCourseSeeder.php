<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MineralProcessingAndMetallurgicalEngineeringCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Mineral Processing and Metallurgical Engineering';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Mineral Processing and Metallurgical Engineering',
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
            ['id' => 7720, 'code' => 'MPME-101', 'name' => 'Introduction to Mineral Processing Engineering', 'credit_hours' => 3],
            ['id' => 7721, 'code' => 'MPME-102', 'name' => 'Mining Methods & Unit Operations', 'credit_hours' => 3],
            ['id' => 7722, 'code' => 'MPME-103', 'name' => 'Mineralogy', 'credit_hours' => 2],
            ['id' => 7723, 'code' => 'MPME-104', 'name' => 'Petrology', 'credit_hours' => 4],
            ['id' => 7724, 'code' => 'MPME-105', 'name' => 'Transport phenomenon', 'credit_hours' => 4],
            ['id' => 7725, 'code' => 'MPME-106', 'name' => 'Surface Phenomenon and Froth Flotation', 'credit_hours' => 3],
            ['id' => 7726, 'code' => 'MPME-107', 'name' => 'Introduction to Metallurgy and Material science', 'credit_hours' => 3],
            ['id' => 7727, 'code' => 'MPME-108', 'name' => 'Extractive Metallurgy', 'credit_hours' => 3],
            ['id' => 7728, 'code' => 'MPME-109', 'name' => 'Physical Metallurgy', 'credit_hours' => 3],
            ['id' => 7729, 'code' => 'MPME-110', 'name' => 'Iron and steel making technology', 'credit_hours' => 3],
            ['id' => 7730, 'code' => 'MPME-111', 'name' => 'Materials Testing Lab', 'credit_hours' => 1],
            ['id' => 7731, 'code' => 'MPME-112', 'name' => 'Phase transformation and heat treatment', 'credit_hours' => 2],
            ['id' => 7732, 'code' => 'MPME-113', 'name' => 'General Geology', 'credit_hours' => 4],
            ['id' => 7733, 'code' => 'MPME-114', 'name' => 'Structural Geology', 'credit_hours' => 3],
            ['id' => 7734, 'code' => 'MPME-115', 'name' => 'Economic geology and geological resources of Ethiopia', 'credit_hours' => 4],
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

        $this->command->info('Seeded ' . count($courses) . ' Mineral Processing and Metallurgical Engineering exit-exam courses (department ' . $deptId . ').');
    }
}
