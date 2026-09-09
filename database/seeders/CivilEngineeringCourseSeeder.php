<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CivilEngineeringCourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $this->command->info('Seeding Civil Engineering courses...');

        $dept = Department::firstOrCreate(
            ['name' => 'Civil Engineering'],
            ['abbreviation' => 'CiEn', 'college_id' => 1] // Assuming college_id 1
        );

        $courses = [
            ['code' => 'CiEn1001', 'name' => 'Construction Materials', 'credit_hours' => 3],
            ['code' => 'CiEn1002', 'name' => 'Building Construction', 'credit_hours' => 3],
            ['code' => 'CiEn2001', 'name' => 'Contract, Specification & Quantity Surveying', 'credit_hours' => 3],
            ['code' => 'CiEn2002', 'name' => 'Construction Project Management', 'credit_hours' => 3],
            ['code' => 'CiEn3001', 'name' => 'Reinforced Concrete Structures I', 'credit_hours' => 3],
            ['code' => 'CiEn3002', 'name' => 'Reinforced Concrete Structures II', 'credit_hours' => 3],
            ['code' => 'CiEn3003', 'name' => 'Steel & Timber Structures', 'credit_hours' => 3],
            ['code' => 'CiEn3004', 'name' => 'Fundamentals of Bridge Design', 'credit_hours' => 3],
            ['code' => 'CiEn3005', 'name' => 'Structural Design', 'credit_hours' => 3],
            ['code' => 'CiEn4001', 'name' => 'Fundamentals of Geotechnical Engineering I', 'credit_hours' => 3],
            ['code' => 'CiEn4002', 'name' => 'Fundamentals of Geotechnical Engineering II', 'credit_hours' => 3],
            ['code' => 'CiEn4003', 'name' => 'Geotechnical Engineering Design I', 'credit_hours' => 3],
            ['code' => 'CiEn4004', 'name' => 'Geotechnical Engineering Design II', 'credit_hours' => 3],
            ['code' => 'CiEn5001', 'name' => 'Traffic and Road Safety Engineering', 'credit_hours' => 3],
            ['code' => 'CiEn5002', 'name' => 'Geometric Design of Highways', 'credit_hours' => 3],
            ['code' => 'CiEn5003', 'name' => 'Pavement Materials, Analysis & Design', 'credit_hours' => 3],
            ['code' => 'CiEn5004', 'name' => 'Hydraulic Structures I', 'credit_hours' => 3],
        ];

        foreach ($courses as $courseData) {
            $course = Course::updateOrCreate(
                ['code' => $courseData['code']],
                [
                    'name' => $courseData['name'],
                    'credit_hours' => $courseData['credit_hours'],
                    'is_active' => true,
                ]
            );

            DB::table('course_department')->updateOrInsert(
                ['course_id' => $course->id, 'department_id' => $dept->id],
                ['created_at' => now(), 'updated_at' => now()]
            );

            $this->command->info("  {$courseData['code']} - {$courseData['name']} ({$courseData['credit_hours']} cr)");
        }

        $this->command->info("Civil Engineering: " . count($courses) . " courses seeded successfully.");
    }
}
