<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\StudentActivityLog;
use App\Models\Exam;
use App\Models\User;

class StudentActivityLogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Get students (excluding admin)
        $students = User::where('role', 'student')->get();

        if ($students->isEmpty()) {
            $this->command->warn('No student users found. Please run UserSeeder first.');
            return;
        }

        // Get exams for reference
        $exams = Exam::all();

        $activityTypes = ['login', 'logout', 'quiz_start', 'quiz_complete', 'exam_start', 'exam_complete', 'study_session', 'resource_access'];
        
        $activities = [];
        
        foreach ($students as $student) {
            foreach ($activityTypes as $index => $activityType) {
                $referenceId = null;
                
                // Set reference_id based on activity type
                if (in_array($activityType, ['exam_start', 'exam_complete', 'quiz_start', 'quiz_complete']) && $exams->isNotEmpty()) {
                    $referenceId = $exams->random()->id;
                }
                
                $activities[] = [
                    'student_id' => $student->id,
                    'activity_type' => $activityType,
                    'reference_id' => $referenceId,
                    'description' => $this->getActivityDescription($activityType, $student->name),
                    'created_at' => now()->subDays(rand(1, 30)),
                    'updated_at' => now()->subDays(rand(1, 30)),
                ];
            }
        }

        // Create activities in batches
        foreach (array_chunk($activities, 100) as $chunk) {
            StudentActivityLog::insert($chunk);
        }
    }

    private function getActivityDescription($type, $studentName)
    {
        $descriptions = [
            'login' => "$studentName logged into the system",
            'logout' => "$studentName logged out of the system",
            'quiz_start' => "$studentName started a quiz session",
            'quiz_complete' => "$studentName completed a quiz with score " . rand(70, 100) . "%",
            'exam_start' => "$studentName started an examination",
            'exam_complete' => "$studentName completed an examination",
            'study_session' => "$studentName began a study session",
            'resource_access' => "$studentName accessed learning resources",
        ];

        return $descriptions[$type] ?? "$studentName performed an activity";
    }
}
