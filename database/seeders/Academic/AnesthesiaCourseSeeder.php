<?php

namespace Database\Seeders\Academic;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AnesthesiaCourseSeeder extends Seeder
{
    public function run(): void
    {
        $deptName = 'Anesthesia';

        $dept = DB::table('departments')->where(function ($q) use ($deptName) {
            $q->where('topic_name', $deptName)->orWhere('name', 'like', $deptName . '%');
        })->whereNull('deleted_at')->first(['id']);

        if (! $dept) {
            $deptId = DB::table('departments')->insertGetId([
                'name' => $deptName,
                'description' => 'Bachelor of Science Degree in Anesthesia',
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
            ['id' => 7120, 'code' => 'ANES-101', 'name' => 'Preoperative and Postoperative assessment and care', 'credit_hours' => 3],
            ['id' => 7121, 'code' => 'ANES-102', 'name' => 'Airway Management', 'credit_hours' => 3],
            ['id' => 7122, 'code' => 'ANES-103', 'name' => 'Obstetrics and Gynecologic Anesthesia', 'credit_hours' => 7],
            ['id' => 7123, 'code' => 'ANES-104', 'name' => 'Neonatal and Pediatrics Anesthesia', 'credit_hours' => 6],
            ['id' => 7124, 'code' => 'ANES-105', 'name' => 'Geriatrics Anesthesia', 'credit_hours' => 3],
            ['id' => 7125, 'code' => 'ANES-106', 'name' => 'Anesthesia for General, Urologic and thoracic emergency Surgeries', 'credit_hours' => 7],
            ['id' => 7126, 'code' => 'ANES-107', 'name' => 'Anesthesia for Trauma and Orthopedics Surgeries', 'credit_hours' => 5],
            ['id' => 7127, 'code' => 'ANES-108', 'name' => 'Anesthesia for Neurosurgery', 'credit_hours' => 4],
            ['id' => 7128, 'code' => 'ANES-109', 'name' => 'Anesthesia for EENT and Maxillofacial surgery', 'credit_hours' => 4],
            ['id' => 7129, 'code' => 'ANES-110', 'name' => 'Pharmacology for Anesthetists', 'credit_hours' => 4],
            ['id' => 7130, 'code' => 'ANES-111', 'name' => 'Anesthesia for Patients with Coexisting disease', 'credit_hours' => 4],
            ['id' => 7131, 'code' => 'ANES-112', 'name' => 'Regional Anesthesia and Pain management', 'credit_hours' => 3],
            ['id' => 7132, 'code' => 'ANES-113', 'name' => 'Emergency and Critical Care', 'credit_hours' => 3],
            ['id' => 7133, 'code' => 'ANES-114', 'name' => 'Introduction to Anesthesia II', 'credit_hours' => 3],
            ['id' => 7134, 'code' => 'ANES-115', 'name' => 'Research Methods, Evidence Based Medicine and Clinical Audit', 'credit_hours' => 3],
            ['id' => 7135, 'code' => 'ANES-116', 'name' => 'Leadership and management', 'credit_hours' => 3],
            ['id' => 7136, 'code' => 'ANES-117', 'name' => 'Health promotion and disease prevention', 'credit_hours' => 4],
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

        $this->command->info('Seeded ' . count($courses) . ' Anesthesia exit-exam courses (department ' . $deptId . ').');
    }
}
