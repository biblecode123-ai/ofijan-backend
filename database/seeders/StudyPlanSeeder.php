<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\User;
use App\Models\Course;
use App\Models\Chapter;
use App\Models\Topic;
use App\Models\StudyPlan;
use App\Models\StudyPlanTarget;
use App\Models\StudyPlanTask;
use App\Models\StudyPlanAvailability;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class StudyPlanSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Study Plans...');

        $departments = Department::all();
        if ($departments->isEmpty()) {
            $this->command->warn('No departments found. Skipping StudyPlanSeeder.');
            return;
        }

        $students = User::where('role_id', function ($q) {
            $q->select('id')->from('roles')->where('name', 'student');
        })->get();
        if ($students->isEmpty()) {
            $students = User::take(3)->get();
        }
        if ($students->isEmpty()) {
            $this->command->warn('No users found. Skipping StudyPlanSeeder.');
            return;
        }

        $purposes = ['exit_exam', 'entrance_exam', 'mid_exam', 'final_exam'];
        $statuses = ['active', 'active', 'active', 'completed', 'cancelled'];

        foreach ($departments as $dept) {
            $student = $students->random();

            foreach ($purposes as $purpose) {
                $status = $statuses[array_rand($statuses)];

                $examDate = match ($purpose) {
                    'exit_exam' => Carbon::now()->addMonths(2),
                    'entrance_exam' => Carbon::now()->addMonths(5),
                    'mid_exam' => Carbon::now()->addWeeks(3),
                    'final_exam' => Carbon::now()->addMonths(1),
                    default => Carbon::now()->addMonth(),
                };

                $plan = StudyPlan::create([
                    'student_id' => $student->id,
                    'purpose' => $purpose,
                    'department_id' => $dept->id,
                    'stream' => $purpose === 'exit_exam' ? 'General' : null,
                    'exam_date' => $examDate->toDateString(),
                    'status' => $status,
                ]);

                $courses = Course::whereHas('departments', function ($q) use ($dept) {
                    $q->where('departments.id', $dept->id);
                })->get();

                if ($courses->isEmpty()) {
                    $courses = Course::take(3)->get();
                }

                $taskOrder = 1;
                $scheduledDate = Carbon::now();

                foreach ($courses->take(4) as $course) {
                    $target = StudyPlanTarget::create([
                        'study_plan_id' => $plan->id,
                        'target_type' => 'course',
                        'course_id' => $course->id,
                    ]);

                    $chapters = Chapter::where('course_id', $course->id)->get();
                    if ($chapters->isEmpty()) {
                        $chapters = Chapter::take(2)->get();
                    }

                    foreach ($chapters->take(3) as $chapter) {
                        $chapterTarget = StudyPlanTarget::create([
                            'study_plan_id' => $plan->id,
                            'target_type' => 'chapter',
                            'chapter_id' => $chapter->id,
                        ]);

                        $tasksPerChapter = rand(2, 4);
                        for ($i = 0; $i < $tasksPerChapter; $i++) {
                            $scheduledDate = $scheduledDate->addDays(rand(1, 3));

                            $timeSlots = [
                                ['start' => '08:00', 'end' => '10:00'],
                                ['start' => '10:00', 'end' => '12:00'],
                                ['start' => '14:00', 'end' => '16:00'],
                                ['start' => '16:00', 'end' => '18:00'],
                                ['start' => '19:00', 'end' => '21:00'],
                            ];
                            $slot = $timeSlots[array_rand($timeSlots)];

                            $taskStatus = match (true) {
                                $status === 'completed' => 'completed',
                                $status === 'paused' => array_rand([0, 1]) ? 'pending' : 'skipped',
                                default => array_rand([0, 0, 0, 1, 1, 2]) === 0 ? 'completed' : 'pending',
                            };

                            StudyPlanTask::create([
                                'study_plan_id' => $plan->id,
                                'study_plan_target_id' => $chapterTarget->id,
                                'title' => $this->getTaskTitle($purpose, $i),
                                'description' => $this->getTaskDescription($purpose, $i),
                                'scheduled_date' => $scheduledDate->toDateString(),
                                'start_time' => $slot['start'],
                                'end_time' => $slot['end'],
                                'planned_minutes' => 120,
                                'status' => $taskStatus,
                                'completed_at' => $taskStatus === 'completed'
                                    ? $scheduledDate->copy()->addHours(rand(1, 3))
                                    : null,
                                'sort_order' => $taskOrder++,
                            ]);
                        }
                    }
                }

                foreach (['morning', 'afternoon', 'evening'] as $period) {
                    StudyPlanAvailability::create([
                        'study_plan_id' => $plan->id,
                        'day_of_week' => array_rand(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday']),
                        'start_time' => match ($period) {
                            'morning' => '08:00',
                            'afternoon' => '14:00',
                            'evening' => '19:00',
                        },
                        'end_time' => match ($period) {
                            'morning' => '12:00',
                            'afternoon' => '17:00',
                            'evening' => '22:00',
                        },
                    ]);
                }

                $this->command->info("  [{$dept->name}] {$purpose} plan ({$status}) — " . $plan->tasks()->count() . " tasks");
            }
        }

        $this->command->info('Study plans seeded successfully.');
    }

    private function getTaskTitle(string $purpose, int $index): string
    {
        $titles = [
            'exit_exam' => [
                'Review high-yield topics for exit exam',
                'Complete practice question set',
                'Focus on weak areas identified in mock test',
                'Revise clinical case studies',
                'Take timed practice exam',
                'Summarize key formulas and concepts',
            ],
            'entrance_exam' => [
                'Study entrance exam syllabus overview',
                'Practice past entrance exam papers',
                'Review core subject fundamentals',
                'Work on timed problem sets',
                'Attend entrance exam prep session',
                'Take a full-length practice test',
            ],
            'mid_exam' => [
                'Review midterm lecture notes',
                'Complete chapter review exercises',
                'Study lecture slides and handouts',
                'Form study group for discussion',
                'Take a practice quiz on covered material',
            ],
            'final_exam' => [
                'Compile comprehensive study notes',
                'Solve past final exam papers',
                'Review all course materials systematically',
                'Focus on frequently tested topics',
                'Do a final revision of key concepts',
                'Take a mock final exam under timed conditions',
            ],
        ];

        $purposeTitles = $titles[$purpose] ?? $titles['exit_exam'];
        return $purposeTitles[$index % count($purposeTitles)];
    }

    private function getTaskDescription(string $purpose, int $index): string
    {
        $descriptions = [
            'exit_exam' => [
                'Go through the most commonly tested topics and ensure mastery of concepts.',
                'Work through a set of practice questions to assess readiness.',
                'Spend extra time on topics where mock test scores were below average.',
                'Study and analyze clinical case scenarios relevant to the exam.',
                'Simulate exam conditions with a timed practice test.',
                'Create condensed revision notes for final review.',
            ],
            'entrance_exam' => [
                'Get familiar with the entrance exam format and topics covered.',
                'Practice previous years\' entrance exam questions under timed conditions.',
                'Review fundamental concepts across all tested subjects.',
                'Work through timed problem sets to build speed and accuracy.',
                'Participate in the prep session to clarify doubts.',
                'Take a complete practice test to identify areas for improvement.',
            ],
            'mid_exam' => [
                'Review all lecture notes and materials covered so far.',
                'Work through review exercises for each chapter.',
                'Re-read lecture slides and annotate key points.',
                'Meet with study partners to discuss difficult concepts.',
                'Test yourself with a practice quiz to check understanding.',
            ],
            'final_exam' => [
                'Organize and compile all notes into a comprehensive study guide.',
                'Solve past final exam papers to understand question patterns.',
                'Systematically review each module and topic in the course.',
                'Identify and focus on the most frequently examined topics.',
                'Do a thorough revision of the most important concepts and formulas.',
                'Simulate real exam conditions with a full-length timed mock exam.',
            ],
        ];

        $purposeDesc = $descriptions[$purpose] ?? $descriptions['exit_exam'];
        return $purposeDesc[$index % count($purposeDesc)];
    }
}
