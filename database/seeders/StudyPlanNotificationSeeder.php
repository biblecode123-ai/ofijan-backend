<?php

namespace Database\Seeders;

use App\Models\StudyPlan;
use App\Models\StudyPlanTask;
use App\Models\StudyPlanNotification;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class StudyPlanNotificationSeeder extends Seeder
{
    public function run(): void
    {
        $studyPlans = StudyPlan::all();
        $user = User::first();

        if ($studyPlans->isEmpty() || !$user) {
            $this->command->warn('No study plans or users found. Skipping StudyPlanNotificationSeeder.');
            return;
        }

        $notificationTypes = ['reminder', 'missed', 'reschedule', 'suggestion'];
        $notificationMessages = [
            'reminder' => 'Don\'t forget your study session scheduled for today.',
            'missed' => 'You missed your scheduled study session.',
            'reschedule' => 'Consider rescheduling your study session for a better time.',
            'suggestion' => 'Based on your progress, we suggest focusing on this topic.',
        ];

        foreach ($studyPlans as $studyPlan) {
            $tasks = $studyPlan->tasks->take(3); // Create notifications for first 3 tasks

            foreach ($tasks as $task) {
                $type = $notificationTypes[array_rand($notificationTypes)];
                
                StudyPlanNotification::create([
                    'user_id' => $user->id,
                    'study_plan_id' => $studyPlan->id,
                    'study_plan_task_id' => $task->id,
                    'type' => $type,
                    'title' => ucfirst($type) . ' Notification',
                    'message' => $notificationMessages[$type],
                    'is_read' => rand(0, 1) === 1,
                    'data' => json_encode([
                        'task_id' => $task->id,
                        'task_title' => $task->title,
                        'scheduled_date' => $task->scheduled_date,
                    ]),
                    'scheduled_date' => $task->scheduled_date,
                    'scheduled_time' => $task->start_time,
                ]);
            }
        }

        $this->command->info('Study plan notifications seeded successfully.');
    }
}
