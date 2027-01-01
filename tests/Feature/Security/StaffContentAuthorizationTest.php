<?php

namespace Tests\Feature\Security;

use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Regression tests for teacher ownership boundaries in question and exam
 * management. The backend, not the CMS UI, is the authorization authority.
 */
class StaffContentAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private function userWithRole(string $slug): User
    {
        $roleId = DB::table('roles')->where('slug', $slug)->value('id');
        $this->assertNotNull($roleId, "Missing role {$slug}; RolesAndPermissionsSeeder must run.");

        return User::factory()->create(['role_id' => (int) $roleId]);
    }

    private function question(int $creatorId, bool $approved = true): Question
    {
        return Question::factory()->create([
            'question_text' => 'What is the purpose of a balance sheet?',
            'question_type' => 'multiple_choice',
            'created_by' => $creatorId,
            'approved' => $approved,
            'points' => 1,
        ]);
    }

    private function exam(int $creatorId): int
    {
        $categoryId = DB::table('exam_categories')->insertGetId([
            'name' => 'Exit Exam',
            'slug' => 'exit-exam-' . uniqid(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return DB::table('exams')->insertGetId([
            'exam_title' => 'Teacher-owned practice exam',
            'category_id' => $categoryId,
            'created_by' => $creatorId,
            'total_time' => 60,
            'is_active' => true,
            'is_premium' => false,
            'audience' => 'public',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
        if (class_exists(\Laravel\Telescope\Telescope::class)) {
            \Laravel\Telescope\Telescope::stopRecording();
        }
    }

    public function test_teacher_can_edit_own_question_but_cannot_mass_assign_creator_or_approval(): void
    {
        $teacher = $this->userWithRole('teacher');
        $other = $this->userWithRole('teacher');
        $question = $this->question($teacher->id, true);

        $this->actingAs($teacher, 'sanctum')
            ->putJson("/api/v1/questions/{$question->id}", [
                'question_text' => 'Updated question text',
                'created_by' => $other->id,
                'approved' => true,
            ])
            ->assertOk();

        $question->refresh();
        $this->assertSame($teacher->id, (int) $question->created_by);
        $this->assertSame('Updated question text', $question->question_text);
        $this->assertFalse((bool) $question->approved, 'Teacher edits must return approved content to review.');
    }

    public function test_teacher_cannot_edit_or_delete_another_teachers_question(): void
    {
        $owner = $this->userWithRole('teacher');
        $actor = $this->userWithRole('teacher');
        $question = $this->question($owner->id);

        $this->actingAs($actor, 'sanctum')
            ->putJson("/api/v1/questions/{$question->id}", ['question_text' => 'Unauthorized change'])
            ->assertForbidden();

        $this->deleteJson("/api/v1/questions/{$question->id}")->assertForbidden();
        $this->assertSame('What is the purpose of a balance sheet?', $question->fresh()->question_text);
    }

    public function test_teacher_cannot_approve_or_bulk_approve_questions(): void
    {
        $teacher = $this->userWithRole('teacher');
        $question = $this->question($teacher->id, false);

        $this->actingAs($teacher, 'sanctum')
            ->putJson("/api/v1/questions/{$question->id}/approve")
            ->assertForbidden();

        $this->postJson('/api/v1/questions/bulk-approve', [
            'question_ids' => [$question->id],
        ])->assertForbidden();

        $this->assertFalse((bool) $question->fresh()->approved);
    }

    public function test_teacher_cannot_create_approved_question_or_attach_to_another_teachers_exam(): void
    {
        $teacher = $this->userWithRole('teacher');
        $other = $this->userWithRole('teacher');
        $foreignExamId = $this->exam($other->id);

        $this->actingAs($teacher, 'sanctum')
            ->postJson('/api/v1/questions', [
                'question_text' => 'A question submitted by a teacher',
                'question_type' => 'multiple_choice',
                'approved' => true,
            ])
            ->assertForbidden();

        $this->postJson('/api/v1/questions', [
            'question_text' => 'A question for another teacher exam',
            'question_type' => 'multiple_choice',
            'exam_id' => $foreignExamId,
        ])->assertForbidden();
    }

    public function test_teacher_cannot_change_options_for_another_teachers_question(): void
    {
        $owner = $this->userWithRole('teacher');
        $actor = $this->userWithRole('teacher');
        $question = $this->question($owner->id);
        $option = QuestionOption::create([
            'question_id' => $question->id,
            'option_label' => 'A',
            'option_text' => 'Original answer',
            'is_correct' => true,
        ]);

        $this->actingAs($actor, 'sanctum')
            ->putJson("/api/v1/question-options/{$option->id}", [
                'option_text' => 'Changed answer',
                'is_correct' => false,
            ])
            ->assertForbidden();

        $this->assertSame('Original answer', $option->fresh()->option_text);
        $this->assertTrue((bool) $option->fresh()->is_correct);
    }

    public function test_teacher_can_manage_only_their_own_exam(): void
    {
        $teacher = $this->userWithRole('teacher');
        $other = $this->userWithRole('teacher');
        $ownExamId = $this->exam($teacher->id);
        $foreignExamId = $this->exam($other->id);

        $this->actingAs($teacher, 'sanctum')
            ->postJson("/api/v1/exams/{$ownExamId}/activate")
            ->assertOk();

        $this->postJson("/api/v1/exams/{$foreignExamId}/activate")
            ->assertForbidden();

        $this->postJson("/api/v1/exams/{$foreignExamId}/inherit-curriculum")
            ->assertForbidden();
    }

    public function test_teacher_cannot_trigger_platform_wide_telegram_broadcast(): void
    {
        $teacher = $this->userWithRole('teacher');
        $examId = $this->exam($teacher->id);

        $this->actingAs($teacher, 'sanctum')
            ->postJson("/api/v1/exams/{$examId}/send-telegram")
            ->assertForbidden();
    }

    public function test_teacher_cannot_manage_question_shared_into_another_owners_exam(): void
    {
        $teacher = $this->userWithRole('teacher');
        $other = $this->userWithRole('teacher');
        $question = $this->question($teacher->id);
        $foreignExamId = $this->exam($other->id);

        DB::table('exam_questions')->insert([
            'exam_id' => $foreignExamId,
            'question_id' => $question->id,
            'order_number' => 1,
            'points' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($teacher, 'sanctum')
            ->putJson("/api/v1/questions/{$question->id}", ['question_text' => 'Shared question edit'])
            ->assertForbidden();
    }
}
