<?php

namespace Tests\Feature;

use App\Models\Chapter;
use App\Models\Course;
use App\Models\Department;
use App\Models\StudentTopicPerformance;
use App\Models\StudySession;
use App\Models\Topic;
use App\Models\User;
use App\Services\StudentAnalyticsService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentAnalyticsServiceTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function topic(string $name): Topic
    {
        $department = Department::factory()->create();
        $course = Course::create([
            'code' => 'ANALYTICS-' . uniqid(),
            'name' => 'Analytics Course',
            'is_active' => true,
        ]);
        $department->courses()->attach($course->id);
        $chapter = Chapter::create([
            'course_id' => $course->id,
            'name' => 'Analytics Chapter',
            'order_index' => 1,
            'is_active' => true,
        ]);

        return Topic::create([
            'chapter_id' => $chapter->id,
            'topic_name' => $name,
            'order_index' => 1,
            'is_active' => true,
        ]);
    }

    public function test_study_summary_uses_tracked_active_seconds_before_elapsed_time(): void
    {
        $student = User::factory()->create();
        StudySession::create([
            'user_id' => $student->id,
            'session_type' => 'note_viewed',
            'status' => 'completed',
            'started_at' => now()->subHour(),
            'ended_at' => now(),
            'active_seconds' => 180,
        ]);

        $summary = app(StudentAnalyticsService::class)->getStudySummary($student->id);

        $this->assertSame(3.0, $summary['total_minutes']);
        $this->assertSame(0.05, $summary['total_hours']);
        $this->assertSame(3.0, $summary['avg_session_minutes']);
    }

    public function test_current_streak_includes_yesterday_when_student_has_not_studied_today(): void
    {
        $timezone = config('study_plan.timezone', 'Africa/Addis_Ababa');
        Carbon::setTestNow(Carbon::parse('2026-12-22 20:00:00', $timezone));
        $student = User::factory()->create();

        foreach (['2026-12-20 09:00:00', '2026-12-21 09:00:00'] as $startedAt) {
            StudySession::create([
                'user_id' => $student->id,
                'session_type' => 'note_viewed',
                'status' => 'completed',
                'started_at' => Carbon::parse($startedAt, $timezone),
                'ended_at' => Carbon::parse($startedAt, $timezone)->addMinutes(10),
                'active_seconds' => 600,
            ]);
        }

        $streak = app(StudentAnalyticsService::class)->getStudyStreak($student->id);

        $this->assertSame(2, $streak['current_streak']);
        $this->assertSame(2, $streak['longest_streak']);
    }

    public function test_topic_mastery_is_question_weighted_and_weak_areas_require_minimum_evidence(): void
    {
        $student = User::factory()->create();
        $perfectTopic = $this->topic('Small perfect topic');
        $weakTopic = $this->topic('Measured weak topic');
        $strongTopic = $this->topic('Measured strong topic');
        $lowEvidenceTopic = $this->topic('Insufficient evidence topic');

        StudentTopicPerformance::create([
            'student_id' => $student->id,
            'topic_id' => $perfectTopic->id,
            'total_questions' => 1,
            'correct_answers' => 1,
            'wrong_answers' => 0,
            'mastery_score' => 100,
        ]);
        StudentTopicPerformance::create([
            'student_id' => $student->id,
            'topic_id' => $weakTopic->id,
            'total_questions' => 5,
            'correct_answers' => 2,
            'wrong_answers' => 3,
            'mastery_score' => 40,
        ]);
        StudentTopicPerformance::create([
            'student_id' => $student->id,
            'topic_id' => $strongTopic->id,
            'total_questions' => 5,
            'correct_answers' => 4,
            'wrong_answers' => 1,
            'mastery_score' => 80,
        ]);
        StudentTopicPerformance::create([
            'student_id' => $student->id,
            'topic_id' => $lowEvidenceTopic->id,
            'total_questions' => 4,
            'correct_answers' => 0,
            'wrong_answers' => 4,
            'mastery_score' => 0,
        ]);

        $service = app(StudentAnalyticsService::class);
        $summary = $service->getTopicMasterySummary($student->id);
        $weakAreas = $service->getWeakAreas($student->id);
        $strongAreas = $service->getStrongAreas($student->id);

        $this->assertSame(46.67, $summary['average_mastery']);
        $this->assertSame([$weakTopic->id], array_column($weakAreas, 'topic_id'));
        $this->assertSame([$strongTopic->id], array_column($strongAreas, 'topic_id'));
    }

    public function test_weekly_activity_uses_active_seconds_for_session_minutes(): void
    {
        $timezone = config('study_plan.timezone', 'Africa/Addis_Ababa');
        Carbon::setTestNow(Carbon::parse('2026-12-22 20:00:00', $timezone));
        $student = User::factory()->create();
        StudySession::create([
            'user_id' => $student->id,
            'session_type' => 'note_viewed',
            'status' => 'completed',
            'started_at' => Carbon::parse('2026-12-22 08:00:00', $timezone),
            'ended_at' => Carbon::parse('2026-12-22 09:00:00', $timezone),
            'active_seconds' => 150,
        ]);

        $days = app(StudentAnalyticsService::class)->getWeeklyActivity($student->id);
        $today = collect($days)->firstWhere('date', '2026-12-22');

        $this->assertNotNull($today);
        $this->assertSame(1, $today['sessions']);
        $this->assertSame(2.5, $today['minutes']);
        $this->assertCount(7, $days);
    }
    public function test_current_streak_resets_after_two_full_days_without_activity(): void
    {
        $timezone = config('study_plan.timezone', 'Africa/Addis_Ababa');
        Carbon::setTestNow(Carbon::parse('2026-12-22 20:00:00', $timezone));
        $student = User::factory()->create();

        StudySession::create([
            'user_id' => $student->id,
            'session_type' => 'note_viewed',
            'status' => 'completed',
            'started_at' => Carbon::parse('2026-12-20 09:00:00', $timezone),
            'ended_at' => Carbon::parse('2026-12-20 09:10:00', $timezone),
            'active_seconds' => 600,
        ]);

        $streak = app(StudentAnalyticsService::class)->getStudyStreak($student->id);

        $this->assertSame(0, $streak['current_streak']);
        $this->assertSame(1, $streak['longest_streak']);
    }


}
