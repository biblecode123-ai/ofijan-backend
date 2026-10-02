<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SociologyCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Sociology';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Sociology in BA',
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
            ['id' => 6100, 'code' => 'SOCI-101', 'name' => 'Social Institutions I: Sociology of Family, Education and Religion', 'credit_hours' => 4],
            ['id' => 6101, 'code' => 'SOCI-102', 'name' => 'Social institutions II: Political Sociology and Sociology of Law', 'credit_hours' => 3],
            ['id' => 6102, 'code' => 'SOCI-103', 'name' => 'Sociology of Work, Industry and Organization', 'credit_hours' => 4],
            ['id' => 6103, 'code' => 'SOCI-104', 'name' => 'Sociological Theories I: Classical Perspectives', 'credit_hours' => 4],
            ['id' => 6104, 'code' => 'SOCI-105', 'name' => 'Sociological Theories II: Contemporary Perspectives', 'credit_hours' => 4],
            ['id' => 6105, 'code' => 'SOCI-106', 'name' => 'Social Research Methods I: Qualitative Research Methods', 'credit_hours' => 3],
            ['id' => 6106, 'code' => 'SOCI-107', 'name' => 'Social Research Methods II: Quantitative Research Methods', 'credit_hours' => 3],
            ['id' => 6107, 'code' => 'SOCI-108', 'name' => 'Social Policy and Planning', 'credit_hours' => 3],
            ['id' => 6108, 'code' => 'SOCI-109', 'name' => 'Project Design and Management', 'credit_hours' => 3],
            ['id' => 6109, 'code' => 'SOCI-110', 'name' => 'Social Problems and Methods of Intervention I', 'credit_hours' => 3],
            ['id' => 6110, 'code' => 'SOCI-111', 'name' => 'Social Identities: Class, Ethnicity and Nationalism', 'credit_hours' => 4],
            ['id' => 6111, 'code' => 'SOCI-112', 'name' => 'Criminology and Correctional Administration', 'credit_hours' => 4],
            ['id' => 6112, 'code' => 'SOCI-113', 'name' => 'Sociology of Modernization and Development', 'credit_hours' => 4],
            ['id' => 6113, 'code' => 'SOCI-114', 'name' => 'Rural Sociology and Rural Development', 'credit_hours' => 4],
            ['id' => 6114, 'code' => 'SOCI-115', 'name' => 'Urban Sociology', 'credit_hours' => 3],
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

        $this->command->info('Seeded ' . count($courses) . ' Sociology exit-exam courses (department ' . $deptId . ').');
    }
}
