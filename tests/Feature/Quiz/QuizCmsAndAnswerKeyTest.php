<?php

namespace Tests\Feature\Quiz;

use App\Models\ExamMode;
use App\Models\League;
use App\Models\Role;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

/**
 * Regressions found while testing the quiz feature end to end (Dec 2026):
 *  - the legacy questions-by-exam endpoint leaked a live quiz's answer key
 *  - partial exam updates (CMS "Toggle Live", schedule) wiped assigned students
 *  - league tier_order / min_xp were dropped on create and update
 *  - a duplicate league name returned a 500 instead of a 422
 */
class QuizCmsAndAnswerKeyTest extends QuizTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        ExamMode::firstOrCreate(['name' => 'gaming'], ['description' => 'Gaming mode']);
    }

    private function userWithRole(string $slug, array $attributes = []): User
    {
        $role = Role::firstOrCreate(['slug' => $slug], ['name' => ucfirst($slug), 'description' => ucfirst($slug)]);

        return User::factory()->create(array_merge(['role_id' => $role->id], $attributes));
    }

    private function student(): User
    {
        return $this->userWithRole('student', [
            'department_id' => $this->testDepartment()->id,
            'is_premium' => true,
            'premium_expires_at' => now()->addDays(30),
        ]);
    }

    public function test_quiz_answer_key_is_hidden_while_student_is_playing(): void
    {
        $quiz = $this->makeQuiz($this->quizCategory());
        $this->addQuestion($quiz);
        $student = $this->student();
        Sanctum::actingAs($student, ['*']);

        $this->postJson("/api/v1/student/exams/{$quiz->id}/start", ['exam_id' => $quiz->id, 'mode' => 'gaming'])
            ->assertOk();

        $payload = $this->getJson("/api/exams/question/by-exam/{$quiz->id}")->assertOk()->json();

        $this->assertNotEmpty($payload);
        foreach ($payload as $question) {
            $this->assertNull($question['answer']);
            $this->assertNull($question['explanation']);
            foreach ($question['options'] as $option) {
                $this->assertArrayNotHasKey('is_correct', $option);
            }
        }
    }

    public function test_quiz_answer_key_is_shown_after_the_quiz_is_completed_and_to_staff(): void
    {
        $quiz = $this->makeQuiz($this->quizCategory());
        $this->addQuestion($quiz);
        $student = $this->student();
        $quiz->examAttempts()->create([
            'user_id' => $student->id,
            'start_time' => now()->subMinutes(5),
            'status' => 'completed',
            'total_questions' => 1,
            'time_taken' => 60,
        ]);

        Sanctum::actingAs($student, ['*']);
        $options = $this->getJson("/api/exams/question/by-exam/{$quiz->id}")->assertOk()->json('0.options');
        $this->assertArrayHasKey('is_correct', $options[0]);

        Sanctum::actingAs($this->userWithRole('admin'), ['*']);
        $options = $this->getJson("/api/exams/question/by-exam/{$quiz->id}")->assertOk()->json('0.options');
        $this->assertArrayHasKey('is_correct', $options[0]);
    }

    public function test_partial_exam_update_keeps_assigned_students(): void
    {
        $quiz = $this->makeQuiz($this->quizCategory());
        $assigned = $this->student();
        Sanctum::actingAs($this->userWithRole('admin'), ['*']);

        $this->putJson("/api/v1/exams/{$quiz->id}", ['audience' => 'specific', 'audience_user_ids' => [$assigned->id]])
            ->assertOk();
        $this->assertSame(1, $quiz->fresh()->audienceAssignments()->count());

        // CMS "Toggle Live" and "Schedule" send only these fields.
        $this->putJson("/api/v1/exams/{$quiz->id}", ['is_active' => false])->assertOk();
        $this->putJson("/api/v1/exams/{$quiz->id}", [
            'active_from' => now()->toDateTimeString(),
            'active_until' => now()->addDay()->toDateTimeString(),
        ])->assertOk();
        $this->assertSame(1, $quiz->fresh()->audienceAssignments()->count());

        // Switching away from "specific" still clears the list.
        $this->putJson("/api/v1/exams/{$quiz->id}", ['audience' => 'public'])->assertOk();
        $this->assertSame(0, $quiz->fresh()->audienceAssignments()->count());
    }

    public function test_league_tier_and_min_xp_are_saved(): void
    {
        Sanctum::actingAs($this->userWithRole('admin'), ['*']);

        $id = $this->postJson('/api/v1/admin/leagues', ['name' => 'Gold', 'tier_order' => 3, 'min_xp' => 500])
            ->assertCreated()
            ->json('data.id');
        $league = League::find($id);
        $this->assertSame([3, 500], [(int) $league->tier_order, (int) $league->min_xp]);

        $this->putJson("/api/v1/admin/leagues/{$id}", ['tier_order' => 4, 'min_xp' => 900])->assertOk();
        $league->refresh();
        $this->assertSame([4, 900], [(int) $league->tier_order, (int) $league->min_xp]);
    }

    public function test_duplicate_league_name_is_a_validation_error(): void
    {
        Sanctum::actingAs($this->userWithRole('admin'), ['*']);

        $this->postJson('/api/v1/admin/leagues', ['name' => 'Gold'])->assertCreated();
        $this->postJson('/api/v1/admin/leagues', ['name' => 'Gold'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('slug');
    }

    public function test_next_league_uses_min_xp(): void
    {
        Sanctum::actingAs($this->userWithRole('admin'), ['*']);
        $this->postJson('/api/v1/admin/leagues', ['name' => 'Bronze', 'tier_order' => 1, 'min_xp' => 0])->assertCreated();
        $this->postJson('/api/v1/admin/leagues', ['name' => 'Silver', 'tier_order' => 2, 'min_xp' => 200])->assertCreated();

        Sanctum::actingAs($this->student(), ['*']);
        $this->getJson('/api/v1/quizzes/my/profile')
            ->assertOk()
            ->assertJsonPath('data.next_league.name', 'Silver')
            ->assertJsonPath('data.xp_to_next_league', 200);
    }

    public function test_admin_league_list_counts_quizzes_and_current_members(): void
    {
        Sanctum::actingAs($this->userWithRole('admin'), ['*']);
        $id = $this->postJson('/api/v1/admin/leagues', ['name' => 'Gold'])->assertCreated()->json('data.id');
        $this->makeQuiz($this->quizCategory(), ['league_id' => $id]);
        $member = $this->student();
        $leaver = $this->student();
        $this->postJson("/api/v1/admin/leagues/{$id}/participants", ['student_id' => $member->id])->assertSuccessful();
        $this->postJson("/api/v1/admin/leagues/{$id}/participants", ['student_id' => $leaver->id])->assertSuccessful();
        $this->deleteJson("/api/v1/admin/leagues/{$id}/participants/{$leaver->id}")->assertSuccessful();

        $this->getJson('/api/v1/admin/leagues')
            ->assertOk()
            ->assertJsonPath('data.0.quizzes_count', 1)
            ->assertJsonPath('data.0.memberships_count', 1);
    }
}
