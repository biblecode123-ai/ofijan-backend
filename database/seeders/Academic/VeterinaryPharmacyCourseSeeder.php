<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VeterinaryPharmacyCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Veterinary Pharmacy';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science in Veterinary Pharmacy',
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
            ['id' => 8320, 'code' => 'VETP-101', 'name' => 'Veterinary Pharmacology I and II', 'credit_hours' => 4],
            ['id' => 8321, 'code' => 'VETP-102', 'name' => 'Pharmacognosy', 'credit_hours' => 4],
            ['id' => 8322, 'code' => 'VETP-103', 'name' => 'Chemistry of Natural Product', 'credit_hours' => 3],
            ['id' => 8323, 'code' => 'VETP-104', 'name' => 'Medicinal Chemistry I and II', 'credit_hours' => 3],
            ['id' => 8324, 'code' => 'VETP-105', 'name' => 'Ethno Veterinary Medicine', 'credit_hours' => 2],
            ['id' => 8325, 'code' => 'VETP-106', 'name' => 'Introduction to Veterinary Pharmacy', 'credit_hours' => 1],
            ['id' => 8326, 'code' => 'VETP-107', 'name' => 'Biopharmaceutics and Clinical Pharmacokinetics', 'credit_hours' => 3],
            ['id' => 8327, 'code' => 'VETP-108', 'name' => 'Veterinary Biochemistry', 'credit_hours' => 4],
            ['id' => 8328, 'code' => 'VETP-109', 'name' => 'Veterinary Pharmaceutical Calculations', 'credit_hours' => 1],
            ['id' => 8329, 'code' => 'VETP-110', 'name' => 'Pharmaceutical Analysis I and II', 'credit_hours' => 4],
            ['id' => 8330, 'code' => 'VETP-111', 'name' => 'Veterinary Toxicology', 'credit_hours' => 2],
            ['id' => 8331, 'code' => 'VETP-112', 'name' => 'Industrial Pharmacy', 'credit_hours' => 3],
            ['id' => 8332, 'code' => 'VETP-113', 'name' => 'Integrated Physical Pharmacy and Pharmaceutics I and II', 'credit_hours' => 4],
            ['id' => 8333, 'code' => 'VETP-114', 'name' => 'Veterinary Integrated Therapeutics I and II', 'credit_hours' => 3],
            ['id' => 8334, 'code' => 'VETP-115', 'name' => 'Veterinary Drug Supply Management', 'credit_hours' => 2],
            ['id' => 8335, 'code' => 'VETP-116', 'name' => 'Veterinary Molecular Biology', 'credit_hours' => 2],
            ['id' => 8336, 'code' => 'VETP-117', 'name' => 'Veterinary Physiology I and II', 'credit_hours' => 3],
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

        $this->command->info('Seeded ' . count($courses) . ' Veterinary Pharmacy exit-exam courses (department ' . $deptId . ').');
    }
}
