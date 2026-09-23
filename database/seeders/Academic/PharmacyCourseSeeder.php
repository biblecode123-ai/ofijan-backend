<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PharmacyCourseSeeder extends Seeder
{
    public function run(): void
    {
        $dept = Department::firstOrCreate(['name' => 'Pharmacy'], ['abbreviation' => 'PHAR', 'college_id' => 1]);
        $courses = [
            ['code' => 'PHAR1001', 'name' => 'Pharmacotherapy I & II', 'credit_hours' => 8],
            ['code' => 'PHAR1002', 'name' => 'Clinical Pharmacy & Patient Care', 'credit_hours' => 5],
            ['code' => 'PHAR1003', 'name' => 'Hospital & Community Pharmacy Practice', 'credit_hours' => 3],
            ['code' => 'PHAR2001', 'name' => 'Physical Pharmacy & Dosage Form Design', 'credit_hours' => 4],
            ['code' => 'PHAR2002', 'name' => 'Industrial Pharmacy & Biopharmaceutics', 'credit_hours' => 4],
            ['code' => 'PHAR2003', 'name' => 'Pharmaceutical Technology & Quality Assurance', 'credit_hours' => 3],
            ['code' => 'PHAR3001', 'name' => 'Pharmacology I & II', 'credit_hours' => 6],
            ['code' => 'PHAR3002', 'name' => 'Toxicology & Drug Safety', 'credit_hours' => 3],
            ['code' => 'PHAR4001', 'name' => 'Medicinal Chemistry I & II', 'credit_hours' => 4],
            ['code' => 'PHAR4002', 'name' => 'Pharmaceutical Analysis & Quality Control', 'credit_hours' => 3],
            ['code' => 'PHAR5001', 'name' => 'Pharmacognosy & Natural Products', 'credit_hours' => 3],
            ['code' => 'PHAR5002', 'name' => 'Pharmaceutical Supply Chain & Ethics', 'credit_hours' => 2],
        ];
        foreach ($courses as $c) {
            $course = Course::updateOrCreate(['code' => $c['code']], ['name' => $c['name'], 'credit_hours' => $c['credit_hours'], 'is_active' => true]);
            DB::table('course_department')->updateOrInsert(['course_id' => $course->id, 'department_id' => $dept->id], ['created_at' => now(), 'updated_at' => now()]);
        }
    }
}
