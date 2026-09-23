<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DentalMedicineCourseSeeder extends Seeder
{
    public function run(): void
    {
        $dept = Department::firstOrCreate(['name' => 'Dental Medicine'], ['abbreviation' => 'DMD', 'college_id' => 1]);
        $courses = [
            ['code' => 'DMD1001', 'name' => 'Operative / Conservative Dentistry', 'credit_hours' => 6],
            ['code' => 'DMD1002', 'name' => 'Endodontics', 'credit_hours' => 6],
            ['code' => 'DMD2001', 'name' => 'Oral & Maxillofacial Surgery', 'credit_hours' => 7],
            ['code' => 'DMD2002', 'name' => 'Dental & Maxillofacial Radiology', 'credit_hours' => 3],
            ['code' => 'DMD3001', 'name' => 'Removable Prosthodontics (Complete & Partial)', 'credit_hours' => 5],
            ['code' => 'DMD3002', 'name' => 'Fixed Prosthodontics & Implantology', 'credit_hours' => 4],
            ['code' => 'DMD4001', 'name' => 'Periodontology & Periodontal Therapy', 'credit_hours' => 4],
            ['code' => 'DMD4002', 'name' => 'Preventive & Community Dentistry', 'credit_hours' => 3],
            ['code' => 'DMD5001', 'name' => 'Pediatric Dentistry (Pedodontics)', 'credit_hours' => 3],
            ['code' => 'DMD5002', 'name' => 'Orthodontics & Dentofacial Orthopedics', 'credit_hours' => 3],
            ['code' => 'DMD6001', 'name' => 'Oral Pathology', 'credit_hours' => 2],
            ['code' => 'DMD6002', 'name' => 'Oral Medicine & Oral Diagnosis', 'credit_hours' => 2],
        ];
        foreach ($courses as $c) {
            $course = Course::updateOrCreate(['code' => $c['code']], ['name' => $c['name'], 'credit_hours' => $c['credit_hours'], 'is_active' => true]);
            DB::table('course_department')->updateOrInsert(['course_id' => $course->id, 'department_id' => $dept->id], ['created_at' => now(), 'updated_at' => now()]);
        }
    }
}
