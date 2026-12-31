<?php

namespace Tests\Feature;

use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\Question;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AttemptPerformanceAnalyticsTest extends TestCase
{
    use RefreshDatabase;

    private User $student;
    private Exam $exam;

    protected function setUp(): void
    {
        parent::setUp();

        $this->student = User::create([
            'name' => 'Performance Student',
            'email' => 'performance-student@example.com',
            'password' => bcrypt('password'),
            'role' => 'student',
        ]);

        $this->exam = Exam::create([
            'exam_title' => 'Attempt Analytics Test',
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
            ->assertJsonPath('data.summary.total', 3)
            ->assertJsonPath('data.summary.answered', 0)
            ->assertJsonPath('data.summary.correct', 0)
            ->assertJsonPath('data.summary.incorrect', 0)
            ->assertJsonPath('data.summary.skipped', 3)
            ->assertJsonPath('data.summary.missed', 3)
            ->assertJsonPath('data.summary.percent', 0)
            ->assertJsonPath('data.historical_metadata_available', true);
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
            ->assertJsonPath('data.curriculum_tree.0.total', 3);
    }

    public function test_student_cannot_view_another_students_attempt_analytics(): void
    {
        $otherStudent = User::create([
            'name' => 'Another Student',
            'email' => 'another-performance-student@example.com',
            'password' => bcrypt('password'),
            'role' => 'student',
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
