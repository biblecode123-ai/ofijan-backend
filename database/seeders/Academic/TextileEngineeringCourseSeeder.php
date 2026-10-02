<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TextileEngineeringCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Textile Engineering';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Textile Engineering',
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
            ['id' => 8240, 'code' => 'TE-101', 'name' => 'Polymer Science and Textile Fibres', 'credit_hours' => 4],
            ['id' => 8241, 'code' => 'TE-102', 'name' => 'Yarn Manufacturing I', 'credit_hours' => 4],
            ['id' => 8242, 'code' => 'TE-103', 'name' => 'Yarn Manufacturing II', 'credit_hours' => 4],
            ['id' => 8243, 'code' => 'TE-104', 'name' => 'Woven Fabric Manufacturing I', 'credit_hours' => 4],
            ['id' => 8244, 'code' => 'TE-105', 'name' => 'Woven Fabric Manufacturing II', 'credit_hours' => 4],
            ['id' => 8245, 'code' => 'TE-106', 'name' => 'Fabric Structure and Design', 'credit_hours' => 4],
            ['id' => 8246, 'code' => 'TE-107', 'name' => 'Knitting Technology I', 'credit_hours' => 3],
            ['id' => 8247, 'code' => 'TE-108', 'name' => 'Knitting Technology II', 'credit_hours' => 3],
            ['id' => 8248, 'code' => 'TE-109', 'name' => 'Non-woven Technology', 'credit_hours' => 2],
            ['id' => 8249, 'code' => 'TE-110', 'name' => 'Textile Pre-treatment and Finishing', 'credit_hours' => 3],
            ['id' => 8250, 'code' => 'TE-111', 'name' => 'Textile coloration and Analysis', 'credit_hours' => 4],
            ['id' => 8251, 'code' => 'TE-112', 'name' => 'Textile Materials Testing', 'credit_hours' => 5],
            ['id' => 8252, 'code' => 'TE-113', 'name' => 'Quality Management and Control', 'credit_hours' => 2],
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

        $this->command->info('Seeded ' . count($courses) . ' Textile Engineering exit-exam courses (department ' . $deptId . ').');
    }
}
