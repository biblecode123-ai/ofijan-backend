<?php

namespace Tests\Feature\Question;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * sync:statistics rebuilds question_stats from completed attempts.
 * It must use the existing QuestionStat model and the real user_id column.
 */
class SyncStatisticsCommandTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (DB::getDriverName() !== 'sqlite') {
            $this->markTestSkipped('Uses a hand-built SQLite schema.');
        }

        foreach ([
            'question_stats', 'option_statistics', 'student_answers', 'exam_attempts',
            'exams', 'questions', 'users',
        ] as $table) {
            Schema::dropIfExists($table);
        }

        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('email')->nullable();
            $t->string('password')->nullable();
            $t->unsignedBigInteger('role_id')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::create('exams', function (Blueprint $t) {
            $t->id();
            $t->string('exam_title')->nullable();
            $t->timestamps();
        });

        Schema::create('questions', function (Blueprint $t) {
            $t->id();
            $t->text('question_text')->nullable();
            $t->string('question_type')->nullable();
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

        Schema::create('exam_attempts', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('user_id');
            $t->unsignedBigInteger('exam_id');
            $t->string('status')->default('completed');
            $t->timestamps();
        });

        Schema::create('student_answers', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('attempt_id');
            $t->unsignedBigInteger('question_id');
            $t->unsignedBigInteger('selected_option_id')->nullable();
            $t->text('answer_text')->nullable();
            $t->boolean('is_correct')->default(false);
            $t->softDeletes();
        });

        (require database_path('migrations/2026_12_30_000001_create_question_stats_table_if_missing.php'))->up();

        $now = now();
        DB::table('users')->insert([
            'id' => 1, 'name' => 'Student One', 'email' => 'student@example.test',
            'created_at' => $now, 'updated_at' => $now,
        ]);
        DB::table('exams')->insert([
            'id' => 1, 'exam_title' => 'Biology Midterm', 'created_at' => $now, 'updated_at' => $now,
        ]);
        DB::table('questions')->insert([
            'id' => 1, 'question_text' => 'What is the powerhouse of the cell?',
            'question_type' => 'essay', 'created_at' => $now, 'updated_at' => $now,
        ]);
        DB::table('exam_attempts')->insert([
            'id' => 1, 'user_id' => 1, 'exam_id' => 1, 'status' => 'completed',
            'created_at' => $now, 'updated_at' => $now,
        ]);
        DB::table('student_answers')->insert([
            'id' => 1, 'attempt_id' => 1, 'question_id' => 1,
            'answer_text' => 'The mitochondria', 'is_correct' => true,
        ]);
    }

    public function test_sync_statistics_builds_question_stats_from_completed_attempts(): void
    {
        $this->artisan('sync:statistics')->assertExitCode(0);

        $stat = DB::table('question_stats')->first();
        $this->assertNotNull($stat);
        $this->assertSame(1, (int) $stat->exam_id);
        $this->assertSame(1, (int) $stat->question_id);
        $this->assertSame(1, (int) $stat->total_attempts);
        $this->assertSame(1, (int) $stat->correct_answers);
        $this->assertSame(1, (int) $stat->unique_users_count);
        $this->assertEquals(1, (float) $stat->difficulty_index);
    }

    public function test_sync_statistics_counts_a_selected_option(): void
    {
        DB::table('student_answers')->insert([
            'id' => 2, 'attempt_id' => 1, 'question_id' => 1,
            'selected_option_id' => 42, 'is_correct' => true,
        ]);

        $this->artisan('sync:statistics')->assertExitCode(0);

        $optionStat = DB::table('option_statistics')
            ->where('question_id', 1)
            ->where('option_id', 42)
            ->first();

        $this->assertNotNull($optionStat);
        $this->assertSame(1, (int) $optionStat->selected_count);
        $this->assertNull($optionStat->deleted_at);
    }

    public function test_kernel_schedule_uses_the_registered_command_name(): void
    {
        $schedule = new \Illuminate\Console\Scheduling\Schedule();
        $kernel = $this->app->make(\App\Console\Kernel::class);
        $scheduleMethod = new \ReflectionMethod($kernel, 'schedule');
        $scheduleMethod->setAccessible(true);
        $scheduleMethod->invoke($kernel, $schedule);

        $scheduledCommands = collect($schedule->events())
            ->map(fn ($event) => (string) $event->command)
            ->filter(fn ($command) => str_contains($command, 'sync:statistics'));

        $this->assertNotEmpty($scheduledCommands, 'Kernel schedule has no sync:statistics event.');
        $this->assertArrayHasKey('sync:statistics', $this->app[\Illuminate\Contracts\Console\Kernel::class]->all());
    }
}
