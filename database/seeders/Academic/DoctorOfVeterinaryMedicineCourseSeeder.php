<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DoctorOfVeterinaryMedicineCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Doctor of Veterinary Medicine';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Doctor of Veterinary Medicine (DVM) Degree Program',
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
            ['id' => 7200, 'code' => 'DVM-101', 'name' => 'Veterinary Parasitology I & II', 'credit_hours' => 8],
            ['id' => 7201, 'code' => 'DVM-102', 'name' => 'Veterinary Microbiology I and II', 'credit_hours' => 8],
            ['id' => 7202, 'code' => 'DVM-103', 'name' => 'Veterinary Immunology', 'credit_hours' => 3],
            ['id' => 7203, 'code' => 'DVM-104', 'name' => 'Veterinary Systemic Pathology', 'credit_hours' => 4],
            ['id' => 7204, 'code' => 'DVM-105', 'name' => 'Veterinary Clinical Pathology I & II', 'credit_hours' => 6],
            ['id' => 7205, 'code' => 'DVM-106', 'name' => 'Veterinary Ethics and Jurisprudence', 'credit_hours' => 2],
            ['id' => 7206, 'code' => 'DVM-107', 'name' => 'Animal Behavior and Welfare', 'credit_hours' => 2],
            ['id' => 7207, 'code' => 'DVM-108', 'name' => 'Veterinary General Medicine', 'credit_hours' => 4],
            ['id' => 7208, 'code' => 'DVM-109', 'name' => 'Large Animal Medicine', 'credit_hours' => 4],
            ['id' => 7209, 'code' => 'DVM-110', 'name' => 'Small Animal Medicine', 'credit_hours' => 3],
            ['id' => 7210, 'code' => 'DVM-111', 'name' => 'Veterinary Clinical Diagnosis', 'credit_hours' => 3],
            ['id' => 7211, 'code' => 'DVM-112', 'name' => 'Veterinary Pharmacology and Therapeutics I & II', 'credit_hours' => 6],
            ['id' => 7212, 'code' => 'DVM-113', 'name' => 'Veterinary General Surgery and Anesthesiology', 'credit_hours' => 3],
            ['id' => 7213, 'code' => 'DVM-114', 'name' => 'Veterinary Operative Surgery', 'credit_hours' => 2],
            ['id' => 7214, 'code' => 'DVM-115', 'name' => 'Theriogenology I & II', 'credit_hours' => 6],
            ['id' => 7215, 'code' => 'DVM-116', 'name' => 'Veterinary Public Health I & II', 'credit_hours' => 6],
            ['id' => 7216, 'code' => 'DVM-117', 'name' => 'Veterinary Epidemiology', 'credit_hours' => 3],
            ['id' => 7217, 'code' => 'DVM-118', 'name' => 'Biostatistics and Research Methodology', 'credit_hours' => 3],
            ['id' => 7218, 'code' => 'DVM-119', 'name' => 'Veterinary Preventive Medicine', 'credit_hours' => 3],
            ['id' => 7219, 'code' => 'DVM-120', 'name' => 'Animal Health Extension and Pastoralism', 'credit_hours' => 2],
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

        $this->command->info('Seeded ' . count($courses) . ' Doctor of Veterinary Medicine exit-exam courses (department ' . $deptId . ').');
    }
}
