<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AccountingCourseSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Accounting & Finance courses...');

        $dept = Department::firstOrCreate(
            ['name' => 'Accounting & Finance'],
            ['abbreviation' => 'AcFi', 'college_id' => 1] // Assuming college_id 1
        );

        $courses = [
            ['code' => 'AcFi1001', 'name' => 'Fundamentals of Accounting I', 'credit_hours' => 4],
            ['code' => 'AcFi1002', 'name' => 'Fundamentals of Accounting II', 'credit_hours' => 4],
            ['code' => 'AcFi2001', 'name' => 'Intermediate Financial Accounting I', 'credit_hours' => 4],
            ['code' => 'AcFi2002', 'name' => 'Intermediate Financial Accounting II', 'credit_hours' => 4],
            ['code' => 'AcFi3001', 'name' => 'Advanced Financial Accounting I', 'credit_hours' => 3],
            ['code' => 'AcFi3002', 'name' => 'Advanced Financial Accounting II', 'credit_hours' => 4],
            ['code' => 'AcFi3003', 'name' => 'Cost and Management Accounting I', 'credit_hours' => 3],
            ['code' => 'AcFi3004', 'name' => 'Cost and Management Accounting II', 'credit_hours' => 3],
            ['code' => 'AcFi4001', 'name' => 'Financial Management I', 'credit_hours' => 3],
            ['code' => 'AcFi4002', 'name' => 'Financial Management II', 'credit_hours' => 3],
            ['code' => 'AcFi4003', 'name' => 'Financial Markets and Institutions', 'credit_hours' => 4],
            ['code' => 'AcFi5001', 'name' => 'Auditing Principles and Practices I', 'credit_hours' => 3],
            ['code' => 'AcFi5002', 'name' => 'Auditing Principles and Practices II', 'credit_hours' => 3],
            ['code' => 'AcFi5003', 'name' => 'Public Finance and Taxation', 'credit_hours' => 3],
            ['code' => 'AcFi5004', 'name' => 'Accounting for Public Sector & Civil Society', 'credit_hours' => 3],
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

        $this->command->info("Accounting & Finance: " . count($courses) . " courses seeded successfully.");
    }
}
