<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BiologyCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptId = DB::table('departments')->where('topic_name', 'Biology')->whereNull('deleted_at')->value('id');

        if (! $deptId) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => 'Biology',
                'description' => 'Bachelor of Science (B.Sc.) in Biology',
                'college_id' => 1,
                'exam_category_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $this->command->info('Created "Biology" department (id ' . $deptId . ').');
        }

        $courses = [
            ['id' => 1006, 'code' => 'BIO-101', 'name' => 'Cell Biology', 'credit_hours' => 3],
            ['id' => 1007, 'code' => 'BIO-102', 'name' => 'Genetics', 'credit_hours' => 3],
            ['id' => 1008, 'code' => 'BIO-103', 'name' => 'Seed Plants', 'credit_hours' => 3],
            ['id' => 1009, 'code' => 'BIO-104', 'name' => 'Plant Anatomy and Physiology', 'credit_hours' => 4],
            ['id' => 1010, 'code' => 'BIO-105', 'name' => 'Vertebrate Zoology', 'credit_hours' => 4],
            ['id' => 1011, 'code' => 'BIO-106', 'name' => 'Mammalian Anatomy & Physiology', 'credit_hours' => 4],
            ['id' => 1012, 'code' => 'BIO-107', 'name' => 'Applied Entomology', 'credit_hours' => 3],
            ['id' => 1013, 'code' => 'BIO-108', 'name' => 'Fisheries and Aquaculture', 'credit_hours' => 2],
            ['id' => 1014, 'code' => 'BIO-109', 'name' => 'General Microbiology', 'credit_hours' => 3],
            ['id' => 1015, 'code' => 'BIO-110', 'name' => 'Mycology', 'credit_hours' => 2],
            ['id' => 1016, 'code' => 'BIO-111', 'name' => 'Parasitology', 'credit_hours' => 3],
            ['id' => 1017, 'code' => 'BIO-112', 'name' => 'Principles of Ecology', 'credit_hours' => 3],
            ['id' => 1018, 'code' => 'BIO-113', 'name' => 'Conservation and Management of Natural Resources', 'credit_hours' => 2],
            ['id' => 1019, 'code' => 'BIO-114', 'name' => 'Biological Laboratory & Field Techniques', 'credit_hours' => 2],
            ['id' => 1020, 'code' => 'BIO-115', 'name' => 'Research Methods and Report Writing in Science', 'credit_hours' => 2],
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

        $this->command->info('Seeded ' . count($courses) . ' Biology exit-exam courses (department ' . $deptId . ').');
    }
}
