<?php

namespace Database\Seeders;

use App\Models\StudyPlan;
use App\Models\User;
use App\Models\Department;
use Illuminate\Database\Seeder;

class StudyPlanSeeder extends Seeder
{
    public function run(): void
    {
        // Get a student user
        $student = User::where('role', 'student')->first() ?? User::first();
        
        if (!$student) {
            $this->command->warn('No student user found. Skipping StudyPlanSeeder.');
            return;
        }

        // Get a department
        $department = Department::first();
        
        if (!$department) {
            $this->command->warn('No department found. Skipping StudyPlanSeeder.');
            return;
        }

        // Create comprehensive study plans for different purposes
        $studyPlans = [
            [
                'student_id' => $student->id,
                'purpose' => 'exit_exam',
                'department_id' => $department->id,
                'stream' => 'Natural Science',
                'exam_date' => now()->addMonths(3)->toDateString(),
                'status' => 'active',
            ],
            [
                'student_id' => $student->id,
                'purpose' => 'entrance_exam',
                'department_id' => $department->id,
                'stream' => 'Social Science',
                'exam_date' => now()->addMonths(6)->toDateString(),
                'status' => 'active',
            ],
            [
                'student_id' => $student->id,
                'purpose' => 'mid_exam',
                'department_id' => $department->id,
                'stream' => null,
                'exam_date' => now()->addWeeks(2)->toDateString(),
                'status' => 'active',
            ],
            [
                'student_id' => $student->id,
                'purpose' => 'final_exam',
                'department_id' => $department->id,
                'stream' => null,
                'exam_date' => now()->addMonths(2)->toDateString(),
                'status' => 'active',
            ],
            [
                'student_id' => $student->id,
                'purpose' => 'other',
                'department_id' => $department->id,
                'stream' => null,
                'exam_date' => now()->addMonth()->toDateString(),
                'status' => 'completed',
            ],
            [
                'student_id' => $student->id,
                'purpose' => 'exit_exam',
                'department_id' => $department->id,
                'stream' => 'Business',
                'exam_date' => now()->addMonths(4)->toDateString(),
                'status' => 'active',
            ],
        ];

        foreach ($studyPlans as $plan) {
            StudyPlan::create($plan);
        }

        $this->command->info('Study plans seeded successfully.');
    }
}
