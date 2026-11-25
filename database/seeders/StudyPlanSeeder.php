<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\University;
use App\Models\User;
use App\Models\Course;
use App\Models\Chapter;
use App\Models\Topic;
use App\Models\SubTopic;
use App\Models\StudyPlan;
use App\Models\StudyPlanTarget;
use App\Models\StudyPlanTask;
use App\Models\StudyPlanAvailability;
use App\Models\StudyPlanNotification;
use App\Models\StudySession;
use App\Models\StudyQuiz;
use App\Models\StudyQuizAnswer;
use App\Models\UserActivityLog;
use App\Models\StudentTopicPerformance;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class StudyPlanSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding Study Plans with rich analytics data...');

        $departments = Department::whereNull('deleted_at')->get();
        if ($departments->isEmpty()) {
            $this->command->warn('No departments found. Skipping StudyPlanSeeder.');
            return;
        }

        $universities = University::all();
        $defaultUniversity = $universities->isNotEmpty() ? $universities->first() : null;

        // Ensure student "Metasebiya Elemo ali ds" (and other key students) are set as premium with university/department
        $metasebiya = User::where('name', 'like', '%Metasebiya%')->first();
        if ($metasebiya) {
            $metasebiya->update([
                'is_premium' => true,
                'premium_started_at' => now()->subMonths(1),
                'premium_expires_at' => now()->addYear(),
                'department_id' => $metasebiya->department_id ?? $departments->first()->id,
                'university_id' => $metasebiya->university_id ?? ($defaultUniversity ? $defaultUniversity->id : null),
            ]);
        }

        // Get student role ID
        $studentRoleId = \DB::table('roles')->where('slug', 'student')->value('id') 
            ?? \DB::table('roles')->where('name', 'student')->value('id') 
            ?? 2;

        // Update all student users to have assigned university and department if null
        $studentUsers = User::where('role_id', $studentRoleId)->get();
        foreach ($studentUsers->take(50) as $stud) {
            $stud->update([
                'is_premium' => true,
                'department_id' => $stud->department_id ?? $departments->random()->id,
                'university_id' => $stud->university_id ?? ($defaultUniversity ? $defaultUniversity->id : null),
            ]);
        }

        $students = User::where('is_premium', true)
            ->where('role_id', $studentRoleId)
            ->get();
        
        if ($students->isEmpty()) {
            $this->command->warn('No premium students found. Skipping StudyPlanSeeder.');
            return;
        }

        $purposes = ['exit_exam', 'entrance_exam', 'mid_exam', 'final_exam'];
        $statuses = ['active', 'active', 'active', 'completed'];

        $plansCreated = 0;
        $targetsCreated = 0;
        $tasksCreated = 0;
        $availabilitiesCreated = 0;
        $notificationsCreated = 0;
        $sessionsCreated = 0;
        $quizzesCreated = 0;

        foreach ($departments->take(10) as $dept) {
            // Always ensure Metasebiya has plans, plus other random students
            $deptStudents = $students->where('department_id', $dept->id);
            if ($deptStudents->isEmpty()) {
                $deptStudents = collect([$students->random()]);
            }

            foreach ($deptStudents->take(2) as $student) {
                $courses = Course::whereHas('departments', function ($q) use ($dept) {
                    $q->where('departments.id', $dept->id);
                })->get();

                if ($courses->isEmpty()) {
                    $courses = Course::take(3)->get();
                }
                if ($courses->isEmpty()) {
                    continue;
                }

                foreach ($purposes as $purpose) {
                    $status = $statuses[array_rand($statuses)];

                    $examDate = match ($purpose) {
                        'exit_exam' => Carbon::now()->addMonths(2),
                        'entrance_exam' => Carbon::now()->addMonths(5),
                        'mid_exam' => Carbon::now()->addWeeks(3),
                        'final_exam' => Carbon::now()->addMonths(1),
                    };

                    $plan = StudyPlan::create([
                        'student_id' => $student->id,
                        'purpose' => $purpose,
                        'department_id' => $dept->id,
                        'stream' => $purpose === 'exit_exam' ? 'General' : null,
                        'exam_date' => $examDate->toDateString(),
                        'status' => $status,
                        'created_at' => Carbon::now()->subDays(rand(10, 30)),
                    ]);
                    $plansCreated++;

                    $chapterTargets = collect();
                    $taskOrder = 1;
                    $scheduledDate = Carbon::now()->subDays(10);

                    foreach ($courses->take(3) as $course) {
                        $target = StudyPlanTarget::create([
                            'study_plan_id' => $plan->id,
                            'target_type' => 'course',
                            'course_id' => $course->id,
                        ]);
                        $targetsCreated++;

                        $chapters = Chapter::where('course_id', $course->id)->get();
                        if ($chapters->isEmpty()) {
                            $chapters = Chapter::take(2)->get();
                        }

                        foreach ($chapters->take(2) as $chapter) {
                            $chapterTarget = StudyPlanTarget::create([
                                'study_plan_id' => $plan->id,
                                'target_type' => 'chapter',
                                'chapter_id' => $chapter->id,
                            ]);
                            $targetsCreated++;
                            $chapterTargets->push($chapterTarget);

                            $topics = Topic::where('chapter_id', $chapter->id)->get();
                            foreach ($topics->take(2) as $topic) {
                                $topicTarget = StudyPlanTarget::create([
                                    'study_plan_id' => $plan->id,
                                    'target_type' => 'topic',
                                    'topic_id' => $topic->id,
                                ]);
                                $targetsCreated++;

                                // Seed Topic Performance
                                StudentTopicPerformance::updateOrCreate(
                                    [
                                        'student_id' => $student->id,
                                        'topic_id' => $topic->id,
                                    ],
                                    [
                                        'total_questions' => rand(15, 30),
                                        'correct_answers' => rand(12, 25),
                                        'wrong_answers' => rand(1, 5),
                                        'mastery_score' => rand(75, 95),
                                    ]
                                );

                                $subTopics = SubTopic::where('topic_id', $topic->id)->get();
                                foreach ($subTopics->take(1) as $subTopic) {
                                    StudyPlanTarget::create([
                                        'study_plan_id' => $plan->id,
                                        'target_type' => 'sub_topic',
                                        'sub_topic_id' => $subTopic->id,
                                    ]);
                                    $targetsCreated++;
                                }
                            }

                            $tasksPerChapter = rand(2, 3);
                            for ($i = 0; $i < $tasksPerChapter; $i++) {
                                $scheduledDate = $scheduledDate->copy()->addDays(1);

                                $timeSlots = [
                                    ['start' => '08:00', 'end' => '10:00'],
                                    ['start' => '10:00', 'end' => '12:00'],
                                    ['start' => '14:00', 'end' => '16:00'],
                                    ['start' => '18:00', 'end' => '20:00'],
                                ];
                                $slot = $timeSlots[array_rand($timeSlots)];

                                // Schedule past tasks as completed, future tasks as pending
                                $isPast = $scheduledDate->isPast();
                                $taskStatus = $isPast ? 'completed' : 'pending';

                                $task = StudyPlanTask::create([
                                    'study_plan_id' => $plan->id,
                                    'study_plan_target_id' => $chapterTarget->id,
                                    'title' => $this->getTaskTitle($purpose, $i),
                                    'description' => $this->getTaskDescription($purpose, $i),
                                    'scheduled_date' => $scheduledDate->toDateString(),
                                    'start_time' => $slot['start'],
                                    'end_time' => $slot['end'],
                                    'planned_minutes' => 120,
                                    'status' => $taskStatus,
                                    'completed_at' => $taskStatus === 'completed' ? $scheduledDate->copy()->addHours(2) : null,
                                    'sort_order' => $taskOrder++,
                                ]);
                                $tasksCreated++;

                                // Seed Study Sessions for completed tasks
                                if ($taskStatus === 'completed') {
                                    $durationSecs = rand(3600, 7200); // 1 to 2 hours
                                    StudySession::create([
                                        'user_id' => $student->id,
                                        'study_plan_task_id' => $task->id,
                                        'session_type' => 'practice_session',
                                        'started_at' => $scheduledDate->copy()->setTime(18, 0, 0),
                                        'ended_at' => $scheduledDate->copy()->setTime(18, 0, 0)->addSeconds($durationSecs),
                                        'duration_seconds' => $durationSecs,
                                        'completion_percentage' => 100,
                                    ]);
                                    $sessionsCreated++;

                                    // Seed Study Quiz & Answers
                                    $quizSize = 10;
                                    $quizScore = rand(8, 10);
                                    $quiz = StudyQuiz::create([
                                        'study_plan_task_id' => $task->id,
                                        'student_id' => $student->id,
                                        'size' => $quizSize,
                                        'score' => $quizScore,
                                        'status' => 'completed',
                                        'created_at' => $scheduledDate->copy()->addHours(2),
                                    ]);
                                    $quizzesCreated++;
                                }

                                if (in_array($status, ['active', 'paused'])) {
                                    $notiType = (rand(0, 1) === 0) ? 'reminder' : 'suggestion';
                                    StudyPlanNotification::create([
                                        'user_id' => $student->id,
                                        'study_plan_id' => $plan->id,
                                        'study_plan_task_id' => $task->id,
                                        'type' => $notiType,
                                        'title' => ucfirst($notiType) . ': ' . $task->title,
                                        'message' => $this->getNotificationMessage($notiType, $task->title),
                                        'is_read' => rand(0, 1) === 1,
                                        'data' => [
                                            'task_id' => $task->id,
                                            'task_title' => $task->title,
                                            'scheduled_date' => $task->scheduled_date->toDateString(),
                                        ],
                                        'scheduled_date' => $scheduledDate->toDateString(),
                                        'scheduled_time' => $slot['start'],
                                    ]);
                                    $notificationsCreated++;
                                }
                            }
                        }
                    }

                    // Availabilities
                    $daySchedules = [[1, 3, 5], [2, 4, 6], [1, 2, 3, 4, 5]];
                    $schedule = $daySchedules[array_rand($daySchedules)];
                    foreach ($schedule as $day) {
                        $isWeekend = in_array($day, [0, 6]);
                        StudyPlanAvailability::create([
                            'study_plan_id' => $plan->id,
                            'day_of_week' => $day,
                            'start_time' => $isWeekend ? '09:00' : '18:00',
                            'end_time' => $isWeekend ? '13:00' : '21:00',
                        ]);
                        $availabilitiesCreated++;
                    }

                    // Create consecutive daily study sessions leading up to today to build an active streak (e.g. 5 days)
                    for ($d = 0; $d <= 5; $d++) {
                        $streakDate = Carbon::today()->subDays($d);
                        StudySession::firstOrCreate(
                            [
                                'user_id' => $student->id,
                                'started_at' => $streakDate->copy()->setTime(19, 0, 0),
                            ],
                            [
                                'study_plan_task_id' => $plan->tasks()->first()?->id,
                                'session_type' => 'revision_session',
                                'ended_at' => $streakDate->copy()->setTime(20, 30, 0),
                                'duration_seconds' => 5400, // 90 mins
                                'completion_percentage' => 100,
                            ]
                        );
                    }

                    // Seed user activity log for recent login
                    UserActivityLog::create([
                        'user_id' => $student->id,
                        'activity_type' => 'login',
                        'description' => 'User logged in',
                        'ip_address' => '127.0.0.1',
                        'created_at' => Carbon::now()->subMinutes(rand(5, 60)),
                    ]);

                    $this->command->info("  [{$dept->name} / {$student->name}] {$purpose} ({$status}) — {$chapterTargets->count()} targets, " . $plan->tasks()->count() . " tasks");
                }
            }
        }

        $this->command->info("Study plans successfully seeded: {$plansCreated} plans, {$targetsCreated} targets, {$tasksCreated} tasks, {$sessionsCreated} sessions, {$quizzesCreated} quizzes.");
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

    private function getNotificationMessage(string $type, string $taskTitle): string
    {
        return match ($type) {
            'reminder' => "Don't forget: \"{$taskTitle}\" is scheduled for today.",
            'missed' => "You missed your scheduled task: \"{$taskTitle}\".",
            'reschedule' => "Consider rescheduling: \"{$taskTitle}\" for a better time.",
            'suggestion' => "Based on your progress, we suggest focusing on: \"{$taskTitle}\".",
            default => "You have a task: \"{$taskTitle}\".",
        };
    }
}
