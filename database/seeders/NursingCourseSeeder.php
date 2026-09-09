<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NursingCourseSeeder extends Seeder
{
    public function run(): void
    {
        $dept = Department::firstOrCreate(['name' => 'Nursing'], ['abbreviation' => 'NURS', 'college_id' => 1]);
        $courses = [
            ['code' => 'NURS1001', 'name' => 'Medical Nursing', 'credit_hours' => 5],
            ['code' => 'NURS1002', 'name' => 'Surgical Nursing', 'credit_hours' => 5],
            ['code' => 'NURS1003', 'name' => 'Fundamentals of Nursing', 'credit_hours' => 4],
            ['code' => 'NURS2001', 'name' => 'Maternity & Gynecological Nursing', 'credit_hours' => 6],
            ['code' => 'NURS2002', 'name' => 'Neonatal Nursing & Care', 'credit_hours' => 4],
            ['code' => 'NURS3001', 'name' => 'Pediatric Nursing', 'credit_hours' => 5],
            ['code' => 'NURS3002', 'name' => 'Integrated Management of Newborn & Childhood Illness (IMNCI)', 'credit_hours' => 3],
            ['code' => 'NURS4001', 'name' => 'Community Health Nursing', 'credit_hours' => 5],
            ['code' => 'NURS4002', 'name' => 'Epidemiology & Communicable Disease Control', 'credit_hours' => 3],
            ['code' => 'NURS5001', 'name' => 'Psychiatric & Mental Health Nursing', 'credit_hours' => 3],
            ['code' => 'NURS5002', 'name' => 'Nursing Leadership & Health Services Mgmt', 'credit_hours' => 2],
            ['code' => 'NURS5003', 'name' => 'Nursing Research & Ethics', 'credit_hours' => 1],
        ];
        foreach ($courses as $c) {
            $course = Course::updateOrCreate(['code' => $c['code']], ['name' => $c['name'], 'credit_hours' => $c['credit_hours'], 'is_active' => true]);
            DB::table('course_department')->updateOrInsert(['course_id' => $course->id, 'department_id' => $dept->id], ['created_at' => now(), 'updated_at' => now()]);
        }
    }
}
