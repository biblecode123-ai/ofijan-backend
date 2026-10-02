<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WildlifeAndEcotourismManagementCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Wildlife and Ecotourism Management';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Wildlife and Ecotourism Management',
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
            ['id' => 7080, 'code' => 'WEM-101', 'name' => 'Biodiversity Conservation and Management', 'credit_hours' => 3],
            ['id' => 7081, 'code' => 'WEM-102', 'name' => 'Protected Area Planning and Management', 'credit_hours' => 3],
            ['id' => 7082, 'code' => 'WEM-103', 'name' => 'Wildlife Ecology and Management', 'credit_hours' => 4],
            ['id' => 7083, 'code' => 'WEM-104', 'name' => 'Human-Wildlife Conflict Management', 'credit_hours' => 3],
            ['id' => 7084, 'code' => 'WEM-105', 'name' => 'Ornithology', 'credit_hours' => 3],
            ['id' => 7085, 'code' => 'WEM-106', 'name' => 'Mammalogy', 'credit_hours' => 3],
            ['id' => 7086, 'code' => 'WEM-107', 'name' => 'Zoo and Aquarium Management', 'credit_hours' => 3],
            ['id' => 7087, 'code' => 'WEM-108', 'name' => 'Museum and Herbarium Techniques and Management', 'credit_hours' => 3],
            ['id' => 7088, 'code' => 'WEM-109', 'name' => 'Wildlife Utilization and Trafficking', 'credit_hours' => 3],
            ['id' => 7089, 'code' => 'WEM-110', 'name' => 'Ecotourism Principles and Approaches', 'credit_hours' => 3],
            ['id' => 7090, 'code' => 'WEM-111', 'name' => 'Ecotourism Planning and Management', 'credit_hours' => 3],
            ['id' => 7091, 'code' => 'WEM-112', 'name' => 'Ecotourism Tour Guide Techniques', 'credit_hours' => 2],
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

        $this->command->info('Seeded ' . count($courses) . ' Wildlife and Ecotourism Management exit-exam courses (department ' . $deptId . ').');
    }
}
