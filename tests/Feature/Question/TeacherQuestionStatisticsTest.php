<?php

namespace Tests\Feature\Question;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * Teacher statistics endpoints read the question_stats table through the
 * QuestionStat model. They must not reference the missing QuestionStatistic
 * model.
 */
class TeacherQuestionStatisticsTest extends TestCase
{
    private int $teacherId;
    private int $examId;
    private int $questionId;

    protected function setUp(): void
    {
        parent::setUp();

        if (DB::getDriverName() !== 'sqlite') {
            $this->markTestSkipped('Uses a hand-built SQLite schema.');
        }

        foreach ([
            'question_stats', 'exam_questions', 'question_options', 'option_statistics',
            'exams', 'questions', 'topics', 'users', 'roles',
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
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::create('topics', function (Blueprint $t) {
            $t->id();
            $t->string('topic_name')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::create('questions', function (Blueprint $t) {
            $t->id();
            $t->text('question_text')->nullable();
            $t->string('question_type')->nullable();
            $t->unsignedBigInteger('topic_id')->nullable();
            $t->timestamps();
        });

        Schema::create('exams', function (Blueprint $t) {
            $t->id();
            $t->string('exam_title')->nullable();
            $t->integer('total_time')->nullable();
            $t->unsignedBigInteger('created_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::create('exam_questions', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('exam_id');
            $t->unsignedBigInteger('question_id');
        });

        Schema::create('question_options', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('question_id');
            $t->string('option_label')->nullable();
            $t->text('option_text')->nullable();
            $t->boolean('is_correct')->default(false);
            $t->timestamps();
        });

        Schema::create('option_statistics', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('question_id');
            $t->unsignedBigInteger('option_id');
            $t->integer('selected_count')->default(0);
            $t->timestamps();
            $t->softDeletes();
        });

        (require database_path('migrations/2026_12_30_000001_create_question_stats_table_if_missing.php'))->up();

        $now = now();
        $roleId = DB::table('roles')->insertGetId([
            'name' => 'Teacher', 'slug' => 'teacher', 'created_at' => $now, 'updated_at' => $now,
        ]);
        $this->teacherId = DB::table('users')->insertGetId([
            'name' => 'Teacher One', 'email' => 'teacher@example.test', 'password' => 'x',
            'role_id' => $roleId, 'created_at' => $now, 'updated_at' => $now,
        ]);
        $this->examId = DB::table('exams')->insertGetId([
            'exam_title' => 'Biology Midterm', 'total_time' => 60,
            'created_by' => $this->teacherId, 'created_at' => $now, 'updated_at' => $now,
        ]);
        $topicId = DB::table('topics')->insertGetId([
            'topic_name' => 'Cells', 'created_at' => $now, 'updated_at' => $now,
        ]);
        $this->questionId = DB::table('questions')->insertGetId([
            'question_text' => 'What is the powerhouse of the cell?',
            'question_type' => 'multiple_choice', 'topic_id' => $topicId,
            'created_at' => $now, 'updated_at' => $now,
        ]);
        DB::table('exam_questions')->insert([
            'exam_id' => $this->examId, 'question_id' => $this->questionId,
        ]);
        DB::table('question_stats')->insert([
            'exam_id' => $this->examId,
            'question_id' => $this->questionId,
            'total_attempts' => 10,
            'correct_answers' => 6,
            'wrong_answers' => 3,
            'skipped_answers' => 1,
            'unique_users_count' => 5,
            'difficulty_index' => 0.6000,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    private function teacher(): User
    {
        return User::findOrFail($this->teacherId);
    }

    public function test_teacher_question_statistics_endpoint_reads_question_stats(): void
    {
        $this->actingAs($this->teacher(), 'sanctum');

        $this->getJson("/api/v1/teacher/questions/{$this->questionId}/statistics")
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.statistics.total_attempts', 10)
            ->assertJsonPath('data.statistics.correct_answers', 6)
            ->assertJsonPath('data.statistics.unique_users', 5)
            ->assertJsonPath('data.statistics.difficulty_index', 0.6)
            ->assertJsonPath('data.statistics.difficulty_label', 'easy')
            ->assertJsonPath('data.per_exam.0.exam_title', 'Biology Midterm');
    }

    public function test_teacher_exam_statistics_endpoint_reads_question_stats(): void
    {
        $this->actingAs($this->teacher(), 'sanctum');

        $this->getJson("/api/v1/teacher/exams/{$this->examId}/question-statistics")
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.summary.total_questions', 1)
            ->assertJsonPath('data.summary.easy', 1)
            ->assertJsonPath('data.questions.0.question_text', 'What is the powerhouse of the cell?')
            ->assertJsonPath('data.questions.0.total_attempts', 10);
    }

    public function test_teacher_difficulty_overview_endpoint_reads_question_stats(): void
    {
        $this->actingAs($this->teacher(), 'sanctum');

        $this->getJson('/api/v1/teacher/statistics/difficulty-overview')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.total_questions', 1)
            ->assertJsonPath('data.easy.0.question_id', $this->questionId)
            ->assertJsonPath('data.easy.0.total_attempts', 10);
    }
}
