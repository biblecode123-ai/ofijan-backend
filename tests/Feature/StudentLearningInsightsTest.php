<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\Topic;
use App\Models\ExamCategory;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class StudentLearningInsightsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
        Cache::flush();
    }

    public function test_learning_insights_requires_student_authentication(): void
    {
        $this->getJson('/api/v1/student/learning-insights')->assertUnauthorized();
    }

    public function test_student_can_load_empty_insights_without_division_by_zero(): void
    {
        $student = User::factory()->student()->create();

        $response = $this->actingAs($student, 'sanctum')
            ->getJson('/api/v1/student/learning-insights');

        $response->assertOk()
            ->assertJsonPath('data.timezone', 'Africa/Addis_Ababa')
            ->assertJsonPath('data.coverage.question_bank.available_questions', 0)
            ->assertJsonPath('data.coverage.question_bank.coverage_percentage', null)
            ->assertJsonPath('data.study_plan.status', 'no_active_plan')
            ->assertJsonPath('data.readiness.status', 'unavailable')
            ->assertJsonPath('data.revision.topics', [])
            ->assertJsonPath('data.data_quality.distinct_questions_attempted', 0);
    }

    public function test_non_student_role_cannot_load_student_learning_insights(): void
    {
        $teacher = User::factory()->teacher()->create();

        $this->actingAs($teacher, 'sanctum')
            ->getJson('/api/v1/student/learning-insights')
            ->assertForbidden();
    }

    public function test_mastery_uses_latest_answer_per_distinct_question_and_coverage_counts_distinct_questions(): void
    {
        $student = User::factory()->student()->create();
        $creator = User::factory()->admin()->create();
        $exam = Exam::factory()->create(['created_by' => $creator->id]);
        $topic = Topic::factory()->create(['topic_name' => 'Foundations']);

        $firstAttempt = ExamAttempt::factory()->create([
            'user_id' => $student->id,
            'exam_id' => $exam->id,
        ]);

        $questionIds = [];
        for ($i = 0; $i < 10; $i++) {
            $questionId = (int) DB::table('questions')->insertGetId([
                'exam_id' => $exam->id,
                'topic_id' => $topic->id,
                'question_text' => 'Learning insight question ' . $i,
                'question_type' => 'multiple_choice',
                'created_by' => $creator->id,
                'approved' => true,
                'points' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $questionIds[] = $questionId;
            DB::table('student_answers')->insert([
                'attempt_id' => $firstAttempt->id,
                'question_id' => $questionId,
                'is_correct' => true,
                'answered_at' => now()->subMinutes(10),
                'first_answered_at' => now()->subMinutes(10),
                'time_taken_seconds' => 20,
                'created_at' => now()->subMinutes(10),
                'updated_at' => now()->subMinutes(10),
            ]);
        }

        $retryAttempt = ExamAttempt::factory()->create([
            'user_id' => $student->id,
            'exam_id' => $exam->id,
        ]);
        DB::table('student_answers')->insert([
            'attempt_id' => $retryAttempt->id,
            'question_id' => $questionIds[0],
            'is_correct' => false,
            'answered_at' => now(),
            'first_answered_at' => now(),
            'time_taken_seconds' => 25,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->actingAs($student, 'sanctum')
            ->getJson('/api/v1/student/learning-insights');

        $response->assertOk()
            ->assertJsonPath('data.data_quality.graded_answer_events', 11)
            ->assertJsonPath('data.data_quality.distinct_questions_attempted', 10)
            ->assertJsonPath('data.coverage.question_bank.attempted_questions', 10)
            ->assertJsonPath('data.coverage.question_bank.available_questions', 10)
            ->assertJsonPath('data.mastery.by_topic.0.attempted_questions', 10)
            ->assertJsonPath('data.mastery.by_topic.0.correct_latest', 9)
            ->assertJsonPath('data.mastery.by_topic.0.accuracy_percentage', 90)
            ->assertJsonPath('data.mastery.by_topic.0.mastery_status', 'strong');
    }


    public function test_revision_date_uses_addis_local_date_for_utc_answer_timestamp(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-27 01:00:00', 'Africa/Addis_Ababa'));

        try {
            $student = User::factory()->student()->create();
            $creator = User::factory()->admin()->create();
            $exam = Exam::factory()->create(['created_by' => $creator->id]);
            $topic = Topic::factory()->create(['topic_name' => 'Timezone boundary']);

            $questionId = (int) DB::table('questions')->insertGetId([
                'exam_id' => $exam->id,
                'topic_id' => $topic->id,
                'question_text' => 'Timezone boundary question',
                'question_type' => 'multiple_choice',
                'created_by' => $creator->id,
                'approved' => true,
                'points' => 1,
                'created_at' => '2026-12-26 21:30:00',
                'updated_at' => '2026-12-26 21:30:00',
            ]);

            $attempt = ExamAttempt::factory()->create([
                'user_id' => $student->id,
                'exam_id' => $exam->id,
            ]);

            DB::table('student_answers')->insert([
                'attempt_id' => $attempt->id,
                'question_id' => $questionId,
                'is_correct' => true,
                'answered_at' => '2026-12-26 21:30:00',
                'first_answered_at' => '2026-12-26 21:30:00',
                'time_taken_seconds' => 20,
                'created_at' => '2026-12-26 21:30:00',
                'updated_at' => '2026-12-26 21:30:00',
            ]);

            $this->actingAs($student, 'sanctum')
                ->getJson('/api/v1/student/learning-insights')
                ->assertOk()
                ->assertJsonPath('data.timezone', 'Africa/Addis_Ababa')
                ->assertJsonPath('data.revision.topics.0.next_revision_date', '2026-12-28');
        } finally {
            Carbon::setTestNow();
        }
    }


    public function test_mock_breakdown_uses_only_completed_test_mode_non_real_exam_attempts(): void
    {
        $student = User::factory()->student()->create();
        $creator = User::factory()->admin()->create();
        $category = ExamCategory::factory()->create(['is_real_exam' => false, 'name' => 'Mock Tests']);
        $modeId = (int) DB::table('exam_modes')->insertGetId([
            'name' => 'test',
            'description' => 'Timed mock test mode',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $courseId = (int) DB::table('courses')->insertGetId([
            'code' => 'MOCK-101',
            'name' => 'Mock Course',
            'slug' => 'mock-course',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $exam = Exam::factory()->create([
            'created_by' => $creator->id,
            'category_id' => $category->id,
            'course_id' => $courseId,
        ]);
        $attempt = ExamAttempt::factory()->create([
            'user_id' => $student->id,
            'exam_id' => $exam->id,
            'exam_mode_id' => $modeId,
            'status' => 'completed',
            'total_questions' => 1,
            'completed_at' => now(),
        ]);
        $questionId = (int) DB::table('questions')->insertGetId([
            'exam_id' => $exam->id,
            'course_id' => $courseId,
            'question_text' => 'Mock breakdown question',
            'question_type' => 'multiple_choice',
            'bloom_level' => 'remember',
            'created_by' => $creator->id,
            'approved' => true,
            'points' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('student_answers')->insert([
            'attempt_id' => $attempt->id,
            'question_id' => $questionId,
            'is_correct' => true,
            'answered_at' => now(),
            'first_answered_at' => now(),
            'time_taken_seconds' => 30,
        ]);

        $this->actingAs($student, 'sanctum')
            ->getJson('/api/v1/student/learning-insights')
            ->assertOk()
            ->assertJsonPath('data.mock_exams.status', 'available')
            ->assertJsonPath('data.mock_exams.attempts_count', 1)
            ->assertJsonPath('data.mock_exams.attempts.0.by_course.0.course_name', 'Mock Course')
            ->assertJsonPath('data.mock_exams.attempts.0.by_bloom_level.0.level', 'remember');
    }

}
