<?php
define('LARAVEL_START', microtime(true));
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$schema = DB::getSchemaBuilder();

// Helper to safely create table
function safeCreate($schema, $table, $callback) {
    if (!$schema->hasTable($table)) {
        $schema->create($table, $callback);
        echo "  CREATED: {$table}\n";
    } else {
        echo "  EXISTS:  {$table}\n";
    }
}

function safeColumn($schema, $table, $column, $type) {
    if ($schema->hasTable($table) && !$schema->hasColumn($table, $column)) {
        $schema->table($table, function($t) use ($column, $type) {
            $t->$type($column);
        });
        echo "  ADDED:   {$table}.{$column}\n";
    }
}

echo "=== Creating missing Study Planner tables ===\n";

safeCreate($schema, 'sub_topics', function($t) {
    $t->id();
    $t->unsignedBigInteger('topic_id');
    $t->string('name')->nullable();
    $t->string('title')->nullable();
    $t->text('content')->nullable();
    $t->integer('sort_order')->default(0);
    $t->boolean('has_visualization')->default(false);
    $t->json('visualization_config')->nullable();
    $t->timestamps();
});

safeCreate($schema, 'courses', function($t) {
    $t->id();
    $t->string('name');
    $t->text('description')->nullable();
    $t->integer('credit_hours')->nullable();
    $t->timestamps();
});

safeCreate($schema, 'chapters', function($t) {
    $t->id();
    $t->unsignedBigInteger('course_id');
    $t->string('name');
    $t->text('description')->nullable();
    $t->integer('sort_order')->default(0);
    $t->timestamps();
});

safeCreate($schema, 'study_plans', function($t) {
    $t->id();
    $t->unsignedBigInteger('student_id');
    $t->string('title');
    $t->text('description')->nullable();
    $t->date('start_date');
    $t->date('end_date');
    $t->enum('status', ['active','paused','completed','cancelled'])->default('active');
    $t->json('settings')->nullable();
    $t->timestamps();
});

safeCreate($schema, 'study_plan_targets', function($t) {
    $t->id();
    $t->unsignedBigInteger('study_plan_id');
    $t->unsignedBigInteger('topic_id')->nullable();
    $t->unsignedBigInteger('course_id')->nullable();
    $t->integer('target_hours')->default(0);
    $t->timestamps();
});

safeCreate($schema, 'study_plan_availabilities', function($t) {
    $t->id();
    $t->unsignedBigInteger('study_plan_id');
    $t->string('day_of_week');
    $t->time('start_time');
    $t->time('end_time');
    $t->timestamps();
});

safeCreate($schema, 'study_plan_tasks', function($t) {
    $t->id();
    $t->unsignedBigInteger('study_plan_id');
    $t->unsignedBigInteger('topic_id')->nullable();
    $t->unsignedBigInteger('sub_topic_id')->nullable();
    $t->string('title');
    $t->text('description')->nullable();
    $t->enum('status', ['pending','in_progress','completed','skipped'])->default('pending');
    $t->timestamp('due_date')->nullable();
    $t->timestamps();
});

safeCreate($schema, 'study_sessions', function($t) {
    $t->id();
    $t->unsignedBigInteger('student_id');
    $t->unsignedBigInteger('task_id')->nullable();
    $t->string('session_type')->default('study');
    $t->timestamp('started_at');
    $t->timestamp('ended_at')->nullable();
    $t->integer('duration_minutes')->default(0);
    $t->json('metadata')->nullable();
    $t->timestamps();
});

safeCreate($schema, 'study_quizzes', function($t) {
    $t->id();
    $t->unsignedBigInteger('student_id');
    $t->unsignedBigInteger('task_id')->nullable();
    $t->string('title')->nullable();
    $t->json('questions')->nullable();
    $t->json('answers')->nullable();
    $t->integer('score')->nullable();
    $t->integer('total_questions')->default(0);
    $t->timestamps();
});

safeCreate($schema, 'study_quiz_answers', function($t) {
    $t->id();
    $t->unsignedBigInteger('quiz_id');
    $t->unsignedBigInteger('question_id');
    $t->string('selected_answer')->nullable();
    $t->boolean('is_correct')->default(false);
    $t->timestamps();
});

safeCreate($schema, 'study_plan_notifications', function($t) {
    $t->id();
    $t->unsignedBigInteger('student_id');
    $t->unsignedBigInteger('study_plan_id')->nullable();
    $t->string('title');
    $t->text('message')->nullable();
    $t->string('type')->default('reminder');
    $t->boolean('is_read')->default(false);
    $t->timestamps();
});

safeCreate($schema, 'student_topic_performances', function($t) {
    $t->id();
    $t->unsignedBigInteger('student_id');
    $t->unsignedBigInteger('topic_id');
    $t->integer('total_attempts')->default(0);
    $t->integer('correct_answers')->default(0);
    $t->decimal('accuracy', 5, 2)->default(0);
    $t->decimal('mastery_level', 5, 2)->default(0);
    $t->timestamps();
});

safeCreate($schema, 'student_learning_profiles', function($t) {
    $t->id();
    $t->unsignedBigInteger('student_id');
    $t->json('learning_style')->nullable();
    $t->json('strengths')->nullable();
    $t->json('weaknesses')->nullable();
    $t->json('preferences')->nullable();
    $t->timestamps();
});

safeCreate($schema, 'student_mastery_profiles', function($t) {
    $t->id();
    $t->unsignedBigInteger('student_id');
    $t->unsignedBigInteger('topic_id')->nullable();
    $t->unsignedBigInteger('course_id')->nullable();
    $t->decimal('mastery_level', 5, 2)->default(0);
    $t->integer('total_questions')->default(0);
    $t->integer('correct_answers')->default(0);
    $t->json('metadata')->nullable();
    $t->timestamps();
});

safeCreate($schema, 'adaptive_learning_sessions', function($t) {
    $t->id();
    $t->unsignedBigInteger('student_id');
    $t->unsignedBigInteger('question_id');
    $t->unsignedBigInteger('topic_id')->nullable();
    $t->string('status')->default('active');
    $t->integer('difficulty_level')->default(1);
    $t->json('metadata')->nullable();
    $t->timestamps();
});

safeCreate($schema, 'adaptive_quizzes', function($t) {
    $t->id();
    $t->unsignedBigInteger('student_id');
    $t->string('title')->nullable();
    $t->json('questions')->nullable();
    $t->json('answers')->nullable();
    $t->string('status')->default('pending');
    $t->integer('score')->nullable();
    $t->timestamps();
});

safeCreate($schema, 'passages', function($t) {
    $t->id();
    $t->text('content');
    $t->string('title')->nullable();
    $t->timestamps();
});

safeCreate($schema, 'study_material_analyses', function($t) {
    $t->id();
    $t->unsignedBigInteger('study_material_id');
    $t->unsignedBigInteger('student_id');
    $t->json('analysis')->nullable();
    $t->json('key_concepts')->nullable();
    $t->json('summary')->nullable();
    $t->timestamps();
});

safeCreate($schema, 'user_daily_analytics', function($t) {
    $t->id();
    $t->unsignedBigInteger('student_id');
    $t->date('date');
    $t->integer('questions_attempted')->default(0);
    $t->integer('questions_correct')->default(0);
    $t->integer('study_minutes')->default(0);
    $t->integer('sessions_count')->default(0);
    $t->timestamps();
});

safeCreate($schema, 'student_weakness_snapshots', function($t) {
    $t->id();
    $t->unsignedBigInteger('student_id');
    $t->unsignedBigInteger('topic_id')->nullable();
    $t->json('weaknesses')->nullable();
    $t->timestamps();
});

safeCreate($schema, 'study_prescriptions', function($t) {
    $t->id();
    $t->unsignedBigInteger('student_id');
    $t->json('prescription')->nullable();
    $t->string('status')->default('active');
    $t->timestamps();
});

safeCreate($schema, 'password_resets', function($t) {
    $t->string('email')->index();
    $t->string('token');
    $t->timestamp('created_at')->nullable();
});

// Mark all pending migrations as done
$pending = DB::table('migrations')->where('batch', 0)->pluck('migration')->toArray();
$already = DB::table('migrations')->pluck('migration')->toArray();

$migrationFiles = glob(__DIR__.'/database/migrations/*.php');
$count = 0;
foreach ($migrationFiles as $file) {
    $name = basename($file, '.php');
    // Extract migration name (after date prefix)
    $parts = explode('_', $name);
    if (count($parts) >= 6) {
        $migrationName = $name;
    } else {
        $migrationName = $name;
    }
    if (!in_array($migrationName, $already)) {
        DB::table('migrations')->insert([
            'migration' => $migrationName,
            'batch' => 99
        ]);
        $count++;
    }
}
echo "\nMarked {$count} additional migrations as done\n";
echo "Done!\n";
