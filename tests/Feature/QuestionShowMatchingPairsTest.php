<?php

namespace Tests\Feature;

use App\Models\MatchingPair;
use App\Models\Question;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * GET /api/v1/questions/{id} must include a matching question's pairs, so the
 * CMS editor can show and edit them (QuestionController::show).
 *
 * Run with:
 *   DB_CONNECTION=mysql DB_DATABASE=ofijan_audit_test \
 *   php vendor/phpunit/phpunit --bootstrap tests/bootstrap-fast.php \
 *     --filter QuestionShowMatchingPairsTest
 */
class QuestionShowMatchingPairsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware();
    }

    /** @test */
    public function show_returns_matching_pairs_for_a_matching_question()
    {
        $admin = User::factory()->admin()->create();
        $question = Question::factory()->create(['question_type' => 'matching']);

        MatchingPair::create(['question_id' => $question->id, 'left_item' => 'Addis Ababa', 'right_item' => 'Ethiopia']);
        MatchingPair::create(['question_id' => $question->id, 'left_item' => 'Nairobi', 'right_item' => 'Kenya']);

        $this->actingAs($admin, 'sanctum')
            ->getJson("/api/v1/questions/{$question->id}")
            ->assertOk()
            ->assertJsonCount(2, 'data.matching_pairs')
            ->assertJsonFragment(['left_item' => 'Addis Ababa', 'right_item' => 'Ethiopia'])
            ->assertJsonFragment(['left_item' => 'Nairobi', 'right_item' => 'Kenya']);
    }
}
