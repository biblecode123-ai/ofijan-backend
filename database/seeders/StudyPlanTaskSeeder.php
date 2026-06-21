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
            'Study Chapter 2 - Fundamentals',
            'Review Topic 3 - Key Concepts',
            'Practice Questions - Set A',
            'Revise Previous Material',
            'Take Practice Test - Chapter 2',
            'Focus on Difficult Topics',
            'Prepare Summary Notes',
            'Review Key Concepts',
            'Complete Reading Assignment',
            'Solve Practice Problems',
            'Watch Video Tutorial',
            'Attend Live Session',
            'Group Study Session',
            'Self-Assessment Quiz',
            'Final Review Before Exam',
        ];

        $taskDescriptions = [
            'Read through the chapter and take detailed notes on key concepts.',
            'Review the main topics and ensure understanding of core principles.',
            'Complete practice questions to test knowledge and identify weak areas.',
            'Go over previously studied material to reinforce learning.',
            'Take a timed practice test to simulate exam conditions.',
            'Focus extra time on topics that were identified as difficult.',
            'Create concise summary notes for quick revision before exams.',
            'Review and consolidate understanding of key concepts.',
            'Complete the assigned reading material and prepare questions.',
            'Solve additional practice problems to build problem-solving skills.',
            'Watch the recommended video tutorial for visual explanation.',
            'Participate in the live session and ask clarifying questions.',
            'Join a group study session to discuss and learn collaboratively.',
            'Take a self-assessment quiz to gauge current understanding.',
            'Do a final review of all material before the upcoming exam.',
        ];

        foreach ($studyPlans as $studyPlan) {
            $startDate = now();
            $taskOrder = 1;

            foreach ($studyPlan->targets as $target) {
                // Generate 3-5 tasks per target
                $tasksPerTarget = rand(3, 5);

                for ($i = 0; $i < $tasksPerTarget; $i++) {
                    $scheduledDate = $startDate->copy()->addDays($i * 2);
                    
                    // Randomly assign status with more realistic distribution
                    $statuses = ['pending', 'completed', 'completed', 'completed', 'skipped'];
                    $status = $statuses[array_rand($statuses)];
                    
                    $completedAt = null;
                    if ($status === 'completed') {
                        $completedAt = $scheduledDate->copy()->addHours(rand(1, 3));
                    }

                    // Random time slots
                    $timeSlots = [
                        ['start' => '08:00', 'end' => '10:00', 'minutes' => 120],
                        ['start' => '10:00', 'end' => '12:00', 'minutes' => 120],
                        ['start' => '14:00', 'end' => '16:00', 'minutes' => 120],
                        ['start' => '16:00', 'end' => '18:00', 'minutes' => 120],
                        ['start' => '18:00', 'end' => '20:00', 'minutes' => 120],
                        ['start' => '19:00', 'end' => '21:00', 'minutes' => 120],
                        ['start' => '20:00', 'end' => '22:00', 'minutes' => 120],
                    ];
                    $timeSlot = $timeSlots[array_rand($timeSlots)];

                    $titleIndex = array_rand($taskTitles);
                    
                    StudyPlanTask::create([
                        'study_plan_id' => $studyPlan->id,
                        'study_plan_target_id' => $target->id,
                        'title' => $taskTitles[$titleIndex],
                        'description' => $taskDescriptions[$titleIndex],
                        'scheduled_date' => $scheduledDate->toDateString(),
                        'start_time' => $timeSlot['start'],
                        'end_time' => $timeSlot['end'],
                        'planned_minutes' => $timeSlot['minutes'],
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
