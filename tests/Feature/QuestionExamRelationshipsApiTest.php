<?php

namespace Tests\Feature;

use App\Models\Question;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class QuestionExamRelationshipsApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_v1_question_index_returns_every_exam_linked_through_pivot(): void
    {
        $this->artisan('db:seed', ['--class' => 'RolesAndPermissionsSeeder']);
        $admin = User::factory()->admin()->create();

        $categoryId = DB::table('exam_categories')->insertGetId([
            'name' => 'Question Exam Relationship Test',
            'slug' => 'question-exam-relationship-'.uniqid(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $examIds = [];
        foreach (['First linked exam', 'Second linked exam'] as $title) {
            $examIds[] = (int) DB::table('exams')->insertGetId([
                'exam_title' => $title,
                'category_id' => $categoryId,
                'total_time' => 60,
                'created_by' => $admin->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $question = Question::factory()->create(['created_by' => $admin->id]);
        $question->exams()->attach($examIds);

        $response = $this->actingAs($admin, 'sanctum')->getJson('/api/v1/questions');

        $response->assertOk();

        $questionData = collect($response->json('data'))->firstWhere('id', $question->id);
        $this->assertNotNull($questionData);
        $this->assertEqualsCanonicalizing(
            $examIds,
            collect($questionData['exams'] ?? [])->pluck('id')->map(fn ($id) => (int) $id)->all()
        );
    }
}
