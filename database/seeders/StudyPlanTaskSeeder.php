<?php

namespace Database\Seeders;

use App\Models\StudyPlan;
use App\Models\StudyPlanTask;
use App\Models\StudyPlanTarget;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class StudyPlanTaskSeeder extends Seeder
{
    public function run(): void
    {
        $studyPlans = StudyPlan::with('targets')->get();

        if ($studyPlans->isEmpty()) {
            $this->command->warn('No study plans found. Skipping StudyPlanTaskSeeder.');
            return;
        }

        $taskTitles = [
            'Study Chapter 2',
            'Review Topic 3',
            'Practice Questions',
            'Revise Previous Material',
            'Take Practice Test',
            'Focus on Difficult Topics',
            'Prepare Summary Notes',
            'Review Key Concepts',
        ];

        foreach ($studyPlans as $studyPlan) {
            $startDate = now();
            $taskOrder = 1;

            foreach ($studyPlan->targets as $target) {
                // Generate 3-5 tasks per target
                $tasksPerTarget = rand(3, 5);

                for ($i = 0; $i < $tasksPerTarget; $i++) {
                    $scheduledDate = $startDate->copy()->addDays($i * 2);
                    
                    // Randomly assign status
                    $statuses = ['pending', 'completed', 'skipped'];
                    $status = $statuses[array_rand($statuses)];
                    
                    $completedAt = null;
                    if ($status === 'completed') {
                        $completedAt = $scheduledDate->copy()->addHours(2);
                    }

                    StudyPlanTask::create([
                        'study_plan_id' => $studyPlan->id,
                        'study_plan_target_id' => $target->id,
                        'title' => $taskTitles[array_rand($taskTitles)],
                        'description' => 'Review key concepts and practice questions.',
                        'scheduled_date' => $scheduledDate->toDateString(),
                        'start_time' => '18:00',
                        'end_time' => '20:00',
                        'planned_minutes' => 120,
                        'status' => $status,
                        'completed_at' => $completedAt,
                        'sort_order' => $taskOrder,
                    ]);

                    $taskOrder++;
                }
            }
        }

        $this->command->info('Study plan tasks seeded successfully.');
    }
}
