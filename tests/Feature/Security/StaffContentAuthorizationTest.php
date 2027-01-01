<?php

namespace Tests\Feature\Security;

use App\Models\Department;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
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

        return User::factory()->create(['role_id' => (int) $roleId, 'is_active' => true]);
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

    public function test_student_cannot_trigger_ai_visualization_generation(): void
    {
        $student = $this->userWithRole('student');

        $this->actingAs($student, 'sanctum')
            ->postJson('/api/v1/visualization/question/1/generate')
            ->assertForbidden();

        $this->postJson('/api/visualization/question/1/generate')
            ->assertForbidden();
    }

    public function test_unauthenticated_user_cannot_trigger_ai_visualization_generation(): void
    {
        $this->postJson('/api/v1/visualization/question/1/generate')
            ->assertUnauthorized();
    }

    public function test_legacy_question_delete_route_uses_teacher_ownership_checks(): void
    {
        $owner = $this->userWithRole('teacher');
        $actor = $this->userWithRole('teacher');
        $question = $this->question($owner->id);

        $this->actingAs($actor, 'sanctum')
            ->deleteJson("/api/questions/{$question->id}")
            ->assertForbidden();

        $this->assertDatabaseHas('questions', ['id' => $question->id]);
    }

    public function test_legacy_question_option_delete_route_uses_teacher_ownership_checks(): void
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
            ->deleteJson("/api/question-options/{$option->id}")
            ->assertForbidden();

        $this->assertDatabaseHas('question_options', ['id' => $option->id]);
    }

    public function test_teacher_can_register_students_only_in_their_assigned_department(): void
    {
        $ownDepartment = Department::factory()->create();
        $otherDepartment = Department::factory()->create();
        $teacher = $this->userWithRole('teacher');
        $teacher->update(['department_id' => $ownDepartment->id]);

        $this->actingAs($teacher, 'sanctum')
            ->postJson('/api/teacher/students', [
                'name' => 'Out of Department Student',
                'email' => 'outside.department@example.test',
                'department_id' => $otherDepartment->id,
            ])
            ->assertForbidden();

        $this->assertDatabaseMissing('users', ['email' => 'outside.department@example.test']);
    }

    public function test_teacher_student_import_cannot_link_non_student_accounts(): void
    {
        $department = Department::factory()->create();
        $teacher = $this->userWithRole('teacher');
        $teacher->update(['department_id' => $department->id]);
        $admin = $this->userWithRole('admin');
        $admin->update(['department_id' => $department->id]);

        $this->actingAs($teacher, 'sanctum')
            ->postJson('/api/teacher/students/import', [
                'students' => [[
                    'name' => $admin->name,
                    'email' => $admin->email,
                ]],
            ])
            ->assertOk()
            ->assertJsonPath('imported_count', 0)
            ->assertJsonPath('skipped_count', 1);

        $this->assertDatabaseMissing('teacher_students', [
            'teacher_id' => $teacher->id,
            'student_id' => $admin->id,
        ]);
    }

    public function test_google_exchange_requires_browser_binding_and_is_one_time(): void
    {
        $student = $this->userWithRole('student');
        $code = str_repeat('a', 64);
        $binding = str_repeat('b', 64);
        $key = 'google_oauth_exchange:' . hash('sha256', $code);

        Cache::put($key, [
            'user_id' => $student->id,
            'action' => 'login',
            'binding_hash' => hash('sha256', $binding),
        ], now()->addMinute());

        $this->postJson('/api/v1/auth/google/exchange', ['code' => $code])
            ->assertUnauthorized();

        $this->assertNotNull(Cache::get($key), 'An invalid browser binding must not consume the one-time code.');

        $this->withCookie('ofijan_google_exchange', $binding)
            ->postJson('/api/v1/auth/google/exchange', ['code' => $code])
            ->assertOk()
            ->assertJsonStructure(['data' => ['token', 'token_type']]);

        $this->withCookie('ofijan_google_exchange', $binding)
            ->postJson('/api/v1/auth/google/exchange', ['code' => $code])
            ->assertUnauthorized();
    }

    public function test_google_exchange_refuses_admin_accounts(): void
    {
        $admin = $this->userWithRole('admin');
        $code = str_repeat('c', 64);
        $binding = str_repeat('d', 64);
        $key = 'google_oauth_exchange:' . hash('sha256', $code);

        Cache::put($key, [
            'user_id' => $admin->id,
            'action' => 'login',
            'binding_hash' => hash('sha256', $binding),
        ], now()->addMinute());

        $this->withCookie('ofijan_google_exchange', $binding)
            ->postJson('/api/v1/auth/google/exchange', ['code' => $code])
            ->assertForbidden();

        $this->assertSame(0, $admin->tokens()->count());
    }


}
