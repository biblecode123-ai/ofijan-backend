<?php

namespace Tests\Feature\Question;

use App\Models\Question;
use App\Models\User;
use App\Services\Question\QuestionMappingService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * The live database came from an import and has no question_stats table.
 * POST /api/v1/questions and GET /api/v1/questions/{id} must still work,
 * because QuestionResource reads difficulty_index on every question.
 */
class QuestionStoreShowWithoutStatsTableTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (DB::getDriverName() !== 'sqlite') {
            $this->markTestSkipped('Uses a hand-built SQLite schema.');
        }

        foreach ([
            'question_stats', 'question_options', 'question_images', 'matching_pairs',
            'instructions', 'exam_questions', 'exams', 'question_groups', 'passages',
            'topics', 'questions', 'milestones', 'users', 'roles',
        ] as $table) {
            Schema::dropIfExists($table);
        }

        Schema::create('roles', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug');
            $t->timestamps();
        });

        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('email')->nullable();
            $t->string('password')->nullable();
            $t->unsignedBigInteger('role_id')->nullable();
            $t->boolean('is_active')->default(true);
            $t->boolean('is_premium')->default(false);
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::create('questions', function (Blueprint $t) {
            $t->id();
            $t->text('question_text')->nullable();
            $t->string('question_type')->nullable();
            $t->string('question_image')->nullable();
            $t->text('explanation')->nullable();
            $t->text('answer')->nullable();
            $t->text('matching_data')->nullable();
            $t->string('difficulty')->nullable();
            $t->string('domain')->nullable();
            $t->string('bloom_level')->nullable();
            $t->integer('points')->nullable()->default(1);
            $t->integer('order_number')->default(0);
            $t->boolean('approved')->default(false);
            $t->unsignedBigInteger('created_by')->nullable();
            $t->unsignedBigInteger('passage_id')->nullable();
            $t->unsignedBigInteger('group_id')->nullable();
            $t->unsignedBigInteger('course_id')->nullable();
            $t->unsignedBigInteger('chapter_id')->nullable();
            $t->unsignedBigInteger('topic_id')->nullable();
            $t->unsignedBigInteger('sub_topic_id')->nullable();
            $t->string('visualization_type')->nullable();
            $t->text('visualization_data')->nullable();
            $t->string('visualization_image_prompt')->nullable();
            $t->boolean('visualization_generated')->default(false);
            $t->timestamps();
        });

        Schema::create('topics', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('chapter_id')->nullable();
            $t->string('topic_name')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::create('question_options', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('question_id');
            $t->string('option_label')->nullable();
            $t->text('option_text')->nullable();
            $t->boolean('is_correct')->default(false);
            $t->timestamps();
        });

        Schema::create('question_images', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('question_id');
            $t->string('image_url')->nullable();
            $t->integer('sort_order')->default(0);
            $t->timestamps();
        });

        Schema::create('matching_pairs', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('question_id');
            $t->text('left_item')->nullable();
            $t->text('right_item')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::create('instructions', function (Blueprint $t) {
            $t->id();
            $t->longText('content')->nullable();
            $t->string('type')->nullable();
            $t->string('context_type')->nullable();
            $t->unsignedBigInteger('context_id')->nullable();
            $t->integer('order_index')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('passages', function (Blueprint $t) {
            $t->id();
            $t->string('title')->nullable();
            $t->longText('content')->nullable();
            $t->timestamps();
        });

        Schema::create('question_groups', function (Blueprint $t) {
            $t->id();
            $t->string('title')->nullable();
            $t->text('description')->nullable();
            $t->timestamps();
        });

        Schema::create('exams', function (Blueprint $t) {
            $t->id();
            $t->string('exam_title')->nullable();
            $t->unsignedBigInteger('category_id')->nullable();
            $t->unsignedBigInteger('department_id')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::create('exam_questions', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('exam_id');
            $t->unsignedBigInteger('question_id');
            $t->integer('order_number')->default(0);
            $t->integer('points')->default(1);
            $t->timestamps();
        });

        Schema::create('milestones', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('encoder_id')->nullable();
            $t->string('target_type')->nullable();
            $t->string('status')->nullable();
            $t->date('period_start')->nullable();
            $t->date('period_end')->nullable();
            $t->integer('current_count')->default(0);
            $t->timestamps();
        });

        QuestionMappingService::resetAvailability();
        Question::resetQuestionStatsAvailability();
    }

    protected function tearDown(): void
    {
        QuestionMappingService::resetAvailability();
        Question::resetQuestionStatsAvailability();
        parent::tearDown();
    }

    private function admin(): User
    {
        $now = now();
        $roleId = DB::table('roles')->insertGetId([
            'name' => 'Admin', 'slug' => 'admin', 'created_at' => $now, 'updated_at' => $now,
        ]);
        $userId = DB::table('users')->insertGetId([
            'name' => 'System Admin', 'email' => 'admin@example.test', 'password' => 'x',
            'role_id' => $roleId, 'created_at' => $now, 'updated_at' => $now,
        ]);

        return User::findOrFail($userId);
    }

    public function test_store_question_succeeds_without_question_stats_table(): void
    {
        $this->assertFalse(Schema::hasTable('question_stats'));

        $admin = $this->admin();
        $this->actingAs($admin, 'sanctum');

        $response = $this->postJson('/api/v1/questions', [
            'question_text' => 'Explain the water cycle.',
            'question_type' => 'essay',
            'difficulty' => 'medium',
            'points' => 2,
            'approved' => false,
        ]);

        $response->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.question_text', 'Explain the water cycle.')
            ->assertJsonPath('data.question_type', 'essay')
            ->assertJsonPath('data.difficulty_index', null)
            ->assertJsonPath('data.difficulty_level', 'unknown');

        $this->assertSame(1, DB::table('questions')->count());
        $this->assertSame($admin->id, (int) DB::table('questions')->value('created_by'));
    }

    public function test_question_stats_migration_creates_missing_table_and_enables_admin_stats(): void
    {
        $this->assertFalse(Schema::hasTable('question_stats'));

        (require database_path('migrations/2026_12_30_000001_create_question_stats_table_if_missing.php'))->up();
        Question::resetQuestionStatsAvailability();

        $this->assertTrue(Schema::hasTable('question_stats'));
        foreach ([
            'exam_id', 'question_id', 'total_attempts', 'correct_answers', 'wrong_answers',
            'skipped_answers', 'unique_users_count', 'average_score', 'difficulty_index',
            'average_time_seconds', 'total_time_seconds', 'difficulty_score', 'difficulty_level',
            'confidence_score', 'hint_used_count', 'ai_explanation_count', 'bookmark_count',
            'report_count', 'last_attempted_at',
        ] as $column) {
            $this->assertTrue(Schema::hasColumn('question_stats', $column), "Missing column: {$column}");
        }

        $admin = $this->admin();
        $this->actingAs($admin, 'sanctum');

        $this->getJson('/api/v1/admin/questions/stats/overview')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.total_questions', 0)
            ->assertJsonPath('data.total_attempts', 0);
    }

    public function test_show_question_succeeds_without_question_stats_table(): void
    {
        $this->assertFalse(Schema::hasTable('question_stats'));

        $admin = $this->admin();
        $this->actingAs($admin, 'sanctum');

        $now = now();
        $questionId = DB::table('questions')->insertGetId([
            'question_text' => 'What is photosynthesis?',
            'question_type' => 'essay',
            'points' => 1,
            'order_number' => 0,
            'approved' => false,
            'created_by' => $admin->id,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $response = $this->getJson("/api/v1/questions/{$questionId}");

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.id', $questionId)
            ->assertJsonPath('data.question_text', 'What is photosynthesis?')
            ->assertJsonPath('data.difficulty_index', null)
            ->assertJsonPath('data.difficulty_level', 'unknown');
    }
}
