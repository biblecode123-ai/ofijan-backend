<?php

namespace Tests\Feature\Question;

use App\Models\Question;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * PUT /questions/{id} refuses a text that duplicates another question in the
 * department, but must not refuse a question whose text is unchanged: bulk
 * imports re-send the current text when they only fix the course or the
 * answer key, and older departments already hold duplicate copies.
 */
class QuestionUpdateDuplicateCheckTest extends TestCase
{
    use RefreshDatabase;

    private int $examId;
    private int $otherExamId;

    protected function setUp(): void
    {
        parent::setUp();
        // Telescope's first query after actingAs() can reset lastInsertId().
        if (class_exists(\Laravel\Telescope\Telescope::class)) {
            \Laravel\Telescope\Telescope::stopRecording();
        }
        $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
        $admin = User::factory()->create(['role_id' => (int) DB::table('roles')->where('slug', 'admin')->value('id')]);
        $this->actingAs($admin, 'sanctum');

        $collegeId = DB::table('colleges')->insertGetId(['name' => 'Business', 'created_at' => now(), 'updated_at' => now()]);
        $departmentId = DB::table('departments')->insertGetId(['name' => 'Management', 'college_id' => $collegeId, 'created_at' => now(), 'updated_at' => now()]);
        $categoryId = DB::table('exam_categories')->insertGetId(['name' => 'Exit Exam', 'slug' => 'exit-exam-'.uniqid(), 'created_at' => now(), 'updated_at' => now()]);
        $exam = fn (string $title) => DB::table('exams')->insertGetId([
            'exam_title' => $title, 'category_id' => $categoryId, 'department_id' => $departmentId,
            'created_by' => $admin->id, 'created_at' => now(), 'updated_at' => now(),
        ]);
        $this->examId = $exam('Strategic Management');
        $this->otherExamId = $exam('Model exam');
    }

    private function question(string $text, int $examId): Question
    {
        $q = Question::create(['question_text' => $text, 'question_type' => 'multiple_choice', 'created_by' => auth()->id(), 'approved' => true]);
        DB::table('exam_questions')->insert(['exam_id' => $examId, 'question_id' => $q->id, 'order_number' => 1, 'points' => 1, 'created_at' => now(), 'updated_at' => now()]);

        return $q;
    }

    public function test_unchanged_text_is_saved_even_when_a_copy_exists(): void
    {
        $this->question('Which individuals are most responsible for the success of an organization?', $this->examId);
        $copy = $this->question('Which individuals are most responsible for the success of an organization?', $this->examId);

        $this->putJson("/api/v1/questions/{$copy->id}", [
            'question_text' => 'Which individuals are most responsible for the success of an organization?',
            'difficulty' => 'hard',
        ])->assertOk();

        $this->assertSame('hard', $copy->fresh()->difficulty);
    }

    public function test_changing_the_text_to_a_duplicate_is_still_refused(): void
    {
        $this->question('What is a mission statement?', $this->examId);
        $other = $this->question('What is a vision statement?', $this->otherExamId);

        $this->putJson("/api/v1/questions/{$other->id}", ['question_text' => 'What is a  mission statement?'])
            ->assertStatus(409)
            ->assertJsonPath('code', 'QUESTION_DUPLICATE');
    }

    public function test_moving_an_unchanged_question_into_an_exam_is_still_checked(): void
    {
        $this->question('Define backward integration.', $this->examId);
        $copy = $this->question('Define backward integration.', $this->otherExamId);

        $this->putJson("/api/v1/questions/{$copy->id}", ['question_text' => 'Define backward integration.', 'exam_id' => $this->examId])
            ->assertStatus(409);
    }
}
