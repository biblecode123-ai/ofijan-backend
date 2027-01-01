<?php

namespace Tests\Feature;

use App\Models\Exam;
use App\Models\Course;
use App\Models\ExamAttempt;
use App\Models\ExamCategory;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class AttemptPerformanceAnalyticsTest extends TestCase
{
    use RefreshDatabase;

    private User $student;
    private Exam $exam;
    private Role $studentRole;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();

        $this->studentRole = Role::firstOrCreate(
            ['slug' => 'student'],
            ['name' => 'Student']
        );

        $this->student = User::create([
            'name' => 'Performance Student',
            'email' => 'performance-student@example.com',
            'password' => bcrypt('password'),
            'role_id' => $this->studentRole->id,
        ]);

        $category = ExamCategory::firstOrCreate(
            ['slug' => 'performance-test'],
            ['name' => 'Performance Test', 'is_real_exam' => false]
        );

        $this->exam = Exam::create([
            'exam_title' => 'Attempt Analytics Test',
            'category_id' => $category->id,
            'created_by' => $this->student->id,
            'total_time' => 60,
            'is_active' => true,
        ]);
    }

    public function test_attempt_detail_counts_skipped_questions_from_the_frozen_attempt_set(): void
    {
        $attempt = ExamAttempt::create([
            'user_id' => $this->student->id,
            'exam_id' => $this->exam->id,
            'status' => 'completed',
            'total_questions' => 3,
            'original_exam_question_count' => 100,
            'correct_answers' => 0,
            'wrong_answers' => 0,
            'skipped_answers' => 3,
            'start_time' => now()->subHour(),
            'end_time' => now(),
            'completed_at' => now(),
        ]);

        foreach ([101, 102, 103] as $index => $questionId) {
            DB::table('exam_attempt_question_snapshots')->insert([
                'attempt_id' => $attempt->id,
                'question_id' => $questionId,
                'question_order' => $index + 1,
                'points' => 1,
                'snapshot_source' => 'at_attempt_start',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $response = $this->actingAs($this->student, 'sanctum')
            ->getJson('/api/v1/student/exams/attempts/'.$attempt->id.'/performance-detail');

        $response->assertOk()
            ->assertJsonPath('data.attempt.original_exam_question_count', 100)
            ->assertJsonPath('data.summary.total', 3)
            ->assertJsonPath('data.summary.answered', 0)
            ->assertJsonPath('data.summary.correct', 0)
            ->assertJsonPath('data.summary.incorrect', 0)
            ->assertJsonPath('data.summary.skipped', 3)
            ->assertJsonPath('data.summary.missed', 3)
            ->assertJsonPath('data.summary.percent', 0)
            ->assertJsonPath('data.time_analysis.allocated_seconds_per_question', 36)
            ->assertJsonPath('data.historical_metadata_available', true);

        $this->actingAs($this->student, 'sanctum')
            ->getJson('/api/v1/student/exam-attempts?per_page=10')
            ->assertOk()
            ->assertJsonPath('data.0.exam.original_question_count', 100)
            ->assertJsonPath('data.0.total_questions', 3);
    }

    public function test_curriculum_readiness_is_exam_specific_and_includes_skipped_questions(): void
    {
        $course = Course::factory()->create(['name' => 'Marketing']);
        $attempt = ExamAttempt::create([
            'user_id' => $this->student->id,
            'exam_id' => $this->exam->id,
            'status' => 'completed',
            'total_questions' => 4,
            'start_time' => now()->subHour(),
            'end_time' => now(),
            'completed_at' => now(),
        ]);

        $questions = Question::factory()->count(4)->create();
        foreach ($questions as $index => $question) {
            DB::table('exam_attempt_question_snapshots')->insert([
                'attempt_id' => $attempt->id,
                'question_id' => $question->id,
                'question_order' => $index + 1,
                'points' => 1,
                'course_id' => $course->id,
                'snapshot_source' => 'at_attempt_start',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        foreach ($questions->take(3) as $question) {
            DB::table('student_answers')->insert([
                'attempt_id' => $attempt->id,
                'question_id' => $question->id,
                'answer_text' => 'student response',
                'is_correct' => true,
                'answered_at' => now(),
            ]);
        }

        $response = $this->actingAs($this->student, 'sanctum')
            ->getJson('/api/v1/student/exams/attempts/'.$attempt->id.'/performance-detail');

        $response->assertOk()
            ->assertJsonPath('data.curriculum_tree.0.name', 'Marketing')
            ->assertJsonPath('data.curriculum_tree.0.readiness.status', 'developing')
            ->assertJsonPath('data.curriculum_tree.0.readiness.accuracy', 75)
            ->assertJsonPath('data.curriculum_tree.0.readiness.answered_accuracy', 100)
            ->assertJsonPath('data.curriculum_tree.0.readiness.answered', 3)
            ->assertJsonPath('data.curriculum_tree.0.readiness.skipped', 1);
    }

    public function test_attempt_detail_separates_correct_incorrect_and_skipped_answers(): void
    {
        $attempt = ExamAttempt::create([
            'user_id' => $this->student->id,
            'exam_id' => $this->exam->id,
            'status' => 'completed',
            'total_questions' => 3,
            'start_time' => now()->subHour(),
            'end_time' => now(),
            'completed_at' => now(),
        ]);

        $questions = Question::factory()->count(3)->create();
        foreach ($questions as $index => $question) {
            DB::table('exam_attempt_question_snapshots')->insert([
                'attempt_id' => $attempt->id,
                'question_id' => $question->id,
                'question_order' => $index + 1,
                'points' => 1,
                'snapshot_source' => 'at_attempt_start',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        DB::table('student_answers')->insert([
            [
                'attempt_id' => $attempt->id,
                'question_id' => $questions[0]->id,
                'answer_text' => 'student response',
                'is_correct' => true,
                'answered_at' => now(),
            ],
            [
                'attempt_id' => $attempt->id,
                'question_id' => $questions[1]->id,
                'answer_text' => 'student response',
                'is_correct' => false,
                'answered_at' => now(),
            ],
        ]);

        $response = $this->actingAs($this->student, 'sanctum')
            ->getJson('/api/v1/student/exams/attempts/'.$attempt->id.'/performance-detail');

        $response->assertOk()
            ->assertJsonPath('data.summary.total', 3)
            ->assertJsonPath('data.summary.answered', 2)
            ->assertJsonPath('data.summary.correct', 1)
            ->assertJsonPath('data.summary.incorrect', 1)
            ->assertJsonPath('data.summary.skipped', 1)
            ->assertJsonPath('data.summary.missed', 2)
            ->assertJsonPath('data.summary.percent', 33.33)
            ->assertJsonPath('data.curriculum_tree.0.total', 3)
            ->assertJsonPath('data.curriculum_tree.0.children.0.total', 3)
            ->assertJsonPath('data.curriculum_tree.0.children.0.children.0.total', 3)
            ->assertJsonPath('data.curriculum_tree.0.children.0.children.0.children.0.total', 3);

        $this->actingAs($this->student, 'sanctum')
            ->getJson('/api/v1/student/exam-attempts?per_page=10')
            ->assertOk()
            ->assertJsonPath('data.0.answer_summary.correct', 1)
            ->assertJsonPath('data.0.answer_summary.incorrect', 1)
            ->assertJsonPath('data.0.answer_summary.answered', 2);
    }

    public function test_comparison_uses_other_students_first_completed_attempt_and_marks_retakes(): void
    {
        ExamAttempt::create([
            'user_id' => $this->student->id,
            'exam_id' => $this->exam->id,
            'status' => 'completed',
            'total_questions' => 10,
            'correct_answers' => 2,
            'completed_at' => now()->subDays(12),
            'start_time' => now()->subDays(12)->subHour(),
            'end_time' => now()->subDays(12),
        ]);

        $firstScores = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
        foreach ($firstScores as $index => $correct) {
            $other = User::create([
                'name' => 'Cohort Student '.$index,
                'email' => 'cohort-student-'.$index.'@example.com',
                'password' => bcrypt('password'),
                'role_id' => $this->studentRole->id,
            ]);
            $firstCompletedAt = now()->subDays(10 - $index);
            ExamAttempt::create([
                'user_id' => $other->id,
                'exam_id' => $this->exam->id,
                'status' => 'completed',
                'total_questions' => 10,
                'correct_answers' => $correct,
                'completed_at' => $firstCompletedAt,
                'start_time' => $firstCompletedAt->copy()->subHour(),
                'end_time' => $firstCompletedAt,
            ]);

            if ($index === 0) {
                // A later retake must not replace this student's first result
                // in the anonymous comparison cohort.
                ExamAttempt::create([
                    'user_id' => $other->id,
                    'exam_id' => $this->exam->id,
                    'status' => 'completed',
                    'total_questions' => 10,
                    'correct_answers' => 10,
                    'completed_at' => now()->subMinutes(10),
                    'start_time' => now()->subMinutes(70),
                    'end_time' => now()->subMinutes(10),
                ]);
            }
        }

        $current = ExamAttempt::create([
            'user_id' => $this->student->id,
            'exam_id' => $this->exam->id,
            'status' => 'completed',
            'total_questions' => 1,
            'correct_answers' => 0,
            'start_time' => now()->subMinutes(5),
            'end_time' => now(),
            'completed_at' => now(),
        ]);
        DB::table('exam_attempt_question_snapshots')->insert([
            'attempt_id' => $current->id,
            'question_id' => 999001,
            'question_order' => 1,
            'points' => 1,
            'snapshot_source' => 'at_attempt_start',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->actingAs($this->student, 'sanctum')
            ->getJson('/api/v1/student/exams/attempts/'.$current->id.'/performance-detail');

        $response->assertOk()
            ->assertJsonPath('data.comparison.is_retake', true)
            ->assertJsonPath('data.comparison.score_band', '0-20')
            ->assertJsonPath('data.comparison.overall.other_students', 10)
            ->assertJsonPath('data.comparison.overall.students_count', 11)
            ->assertJsonPath('data.comparison.overall.average_percent', 51.82)
            ->assertJsonPath('data.comparison.overall.percentile', 0);
    }

    public function test_frozen_answer_status_survives_missing_answer_rows(): void
    {
        $attempt = ExamAttempt::create([
            'user_id' => $this->student->id,
            'exam_id' => $this->exam->id,
            'status' => 'completed',
            'total_questions' => 3,
            'start_time' => now()->subHour(),
            'end_time' => now(),
            'completed_at' => now(),
        ]);

        foreach (['correct', 'incorrect', 'skipped'] as $index => $status) {
            DB::table('exam_attempt_question_snapshots')->insert([
                'attempt_id' => $attempt->id,
                'question_id' => 901001 + $index,
                'question_order' => $index + 1,
                'points' => 1,
                'answer_status' => $status,
                'snapshot_source' => 'at_attempt_start',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // No student_answers rows are present: the snapshot remains authoritative.
        $this->actingAs($this->student, 'sanctum')
            ->getJson('/api/v1/student/exams/attempts/'.$attempt->id.'/performance-detail')
            ->assertOk()
            ->assertJsonPath('data.summary.total', 3)
            ->assertJsonPath('data.summary.correct', 1)
            ->assertJsonPath('data.summary.incorrect', 1)
            ->assertJsonPath('data.summary.skipped', 1)
            ->assertJsonPath('data.summary.missed', 2)
            ->assertJsonPath('data.summary.percent', 33.33);
    }

    public function test_legacy_attempt_uses_saved_counters_and_marks_taxonomy_unavailable(): void
    {
        $attempt = ExamAttempt::create([
            'user_id' => $this->student->id,
            'exam_id' => $this->exam->id,
            'status' => 'completed',
            'total_questions' => 5,
            'correct_answers' => 2,
            'wrong_answers' => 1,
            'skipped_answers' => 2,
            'start_time' => now()->subHour(),
            'end_time' => now(),
            'completed_at' => now(),
        ]);

        $this->actingAs($this->student, 'sanctum')
            ->getJson('/api/v1/student/exams/attempts/'.$attempt->id.'/performance-detail')
            ->assertOk()
            ->assertJsonPath('data.summary.total', 5)
            ->assertJsonPath('data.summary.answered', 3)
            ->assertJsonPath('data.summary.correct', 2)
            ->assertJsonPath('data.summary.incorrect', 1)
            ->assertJsonPath('data.summary.skipped', 2)
            ->assertJsonPath('data.summary.missed', 3)
            ->assertJsonPath('data.historical_metadata_available', false)
            ->assertJsonPath('data.curriculum_tree.0.name', 'Unclassified')
            ->assertJsonPath('data.curriculum_tree.0.total', 5);
    }

    public function test_attempt_detail_reports_correct_incorrect_timing_and_previous_exam_patterns(): void
    {
        $questions = Question::factory()->count(7)->create();
        $optionIds = [];
        foreach ($questions as $question) {
            $optionIds[$question->id] = QuestionOption::factory()->create([
                'question_id' => $question->id,
            ])->id;
        }

        $makeAttempt = function (int $questionOffset, array $statuses, array $times, int $minutesAgo) use ($questions, $optionIds) {
            $attempt = ExamAttempt::create([
                'user_id' => $this->student->id,
                'exam_id' => $this->exam->id,
                'status' => 'completed',
                'total_questions' => count($statuses),
                'start_time' => now()->subMinutes($minutesAgo + 30),
                'end_time' => now()->subMinutes($minutesAgo),
                'completed_at' => now()->subMinutes($minutesAgo),
            ]);

            foreach ($statuses as $index => $status) {
                $questionId = $questions[$questionOffset + $index]->id;
                DB::table('exam_attempt_question_snapshots')->insert([
                    'attempt_id' => $attempt->id,
                    'question_id' => $questionId,
                    'question_order' => $index + 1,
                    'points' => 1,
                    'answer_status' => $status,
                    'snapshot_source' => 'at_attempt_start',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                DB::table('student_answers')->insert([
                    'attempt_id' => $attempt->id,
                    'question_id' => $questionId,
                    'selected_option_id' => $optionIds[$questionId],
                    'is_correct' => $status === 'correct',
                    'time_taken_seconds' => $times[$index],
                    'answered_at' => now(),
                ]);
            }

            return $attempt;
        };

        // Two previous exams: 1/2 correct in each (50% historical average).
        $makeAttempt(0, ['correct', 'incorrect'], [60, 30], 120);
        $makeAttempt(2, ['correct', 'incorrect'], [80, 40], 60);

        // Current exam: 2/3 correct. Correct answers average 105s; incorrect 15s.
        $current = $makeAttempt(4, ['correct', 'correct', 'incorrect'], [90, 120, 15], 5);

        $response = $this->actingAs($this->student, 'sanctum')
            ->getJson('/api/v1/student/exams/attempts/'.$current->id.'/performance-detail');

        $response->assertOk()
            ->assertJsonPath('data.time_analysis.available', true)
            ->assertJsonPath('data.time_analysis.correct.timed_questions', 2)
            ->assertJsonPath('data.time_analysis.correct.average_seconds', 105)
            ->assertJsonPath('data.time_analysis.incorrect.timed_questions', 1)
            ->assertJsonPath('data.time_analysis.incorrect.average_seconds', 15)
            ->assertJsonPath('data.time_analysis.allocated_seconds_per_question', 1200)
            ->assertJsonPath('data.historical_patterns.available', true)
            ->assertJsonPath('data.historical_patterns.previous_attempts', 2)
            ->assertJsonPath('data.historical_patterns.previous_average_accuracy', 50)
            ->assertJsonPath('data.historical_patterns.accuracy_change_points', 16.7)
            ->assertJsonPath('data.historical_patterns.average_correct_answer_seconds', 70)
            ->assertJsonPath('data.historical_patterns.average_incorrect_answer_seconds', 35)
            ->assertJsonPath('data.historical_patterns.timed_questions', 4);
    }

    public function test_student_cannot_view_another_students_attempt_analytics(): void
    {
        $otherStudent = User::create([
            'name' => 'Another Student',
            'email' => 'another-performance-student@example.com',
            'password' => bcrypt('password'),
            'role_id' => $this->studentRole->id,
        ]);

        $attempt = ExamAttempt::create([
            'user_id' => $otherStudent->id,
            'exam_id' => $this->exam->id,
            'status' => 'completed',
            'total_questions' => 1,
            'start_time' => now()->subHour(),
            'end_time' => now(),
            'completed_at' => now(),
        ]);

        $this->actingAs($this->student, 'sanctum')
            ->getJson('/api/v1/student/exams/attempts/'.$attempt->id.'/performance-detail')
            ->assertNotFound();
    }
}
