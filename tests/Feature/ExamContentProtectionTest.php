<?php

namespace Tests\Feature;

use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Exam content protection: answer keys must never be reachable through
 * question endpoints by students or guests, and answer submission must be
 * bound to the caller's own active attempt.
 */
class ExamContentProtectionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
    }

    private function questionWithCorrectOption(): Question
    {
        $q = Question::factory()->create(['approved' => true]);
        QuestionOption::factory()->create(['question_id' => $q->id, 'is_correct' => true]);
        QuestionOption::factory()->count(3)->create(['question_id' => $q->id, 'is_correct' => false]);

        return $q;
    }

    /** @test */
    public function guests_cannot_list_the_question_bank()
    {
        $this->getJson('/api/v1/questions')->assertStatus(401);
    }

    /** @test */
    public function students_cannot_list_the_question_bank()
    {
        $student = User::factory()->create();
        $student->assignRole('student');

        $this->actingAs($student, 'sanctum')
            ->getJson('/api/v1/questions')
            ->assertStatus(403);
    }

    /** @test */
    public function practice_answer_endpoint_does_not_leak_keys_to_guests()
    {
        $this->questionWithCorrectOption();

        $this->postJson('/api/v1/questions/1/submit-answer', [
            'selectedAnswer' => 'anything',
        ])->assertStatus(401);
    }

    private function attemptFor(User $user, array $attrs = []): ExamAttempt
    {
        return ExamAttempt::create(array_merge([
            'user_id' => $user->id,
            'exam_id' => Exam::factory()->create()->id,
            'start_time' => now(),
            'status' => 'started',
            'attempt_status' => 'active',
        ], $attrs));
    }

    /** @test */
    public function answer_submission_rejects_other_users_attempts()
    {
        $owner = User::factory()->create();
        $owner->assignRole('student');
        $attacker = User::factory()->create();
        $attacker->assignRole('student');

        $attempt = $this->attemptFor($owner);
        $question = $this->questionWithCorrectOption();

        $this->actingAs($attacker, 'sanctum')
            ->postJson('/api/v1/student/answers/submit', [
                'attempt_id' => $attempt->id,
                'question_id' => $question->id,
                'selected_option' => 'A',
            ])
            ->assertStatus(403);
    }

    /** @test */
    public function answer_submission_rejects_questions_outside_the_attempts_exam()
    {
        $student = User::factory()->create();
        $student->assignRole('student');

        $attempt = $this->attemptFor($student);
        $question = $this->questionWithCorrectOption(); // not attached to the attempt's exam

        $this->actingAs($student, 'sanctum')
            ->postJson('/api/v1/student/answers/submit', [
                'attempt_id' => $attempt->id,
                'question_id' => $question->id,
                'selected_option' => 'A',
            ])
            ->assertStatus(422);
    }

    /** @test */
    public function answer_submission_rejects_completed_attempts()
    {
        $student = User::factory()->create();
        $student->assignRole('student');

        $attempt = $this->attemptFor($student, ['status' => 'completed', 'end_time' => now()]);
        $question = $this->questionWithCorrectOption();

        $this->actingAs($student, 'sanctum')
            ->postJson('/api/v1/student/answers/submit', [
                'attempt_id' => $attempt->id,
                'question_id' => $question->id,
                'selected_option' => 'A',
            ])
            ->assertStatus(422);
    }

    /** @test */
    public function students_cannot_delete_questions()
    {
        $student = User::factory()->create();
        $student->assignRole('student');

        $question = $this->questionWithCorrectOption();

        $this->actingAs($student, 'sanctum')
            ->deleteJson("/api/v1/questions/{$question->id}")
            ->assertStatus(403);
    }
}
