<?php
define('LARAVEL_START', microtime(true));
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$schema = DB::getSchemaBuilder();

// Create study_materials if missing
if (!$schema->hasTable('study_materials')) {
    $schema->create('study_materials', function($t) {
        $t->id();
        $t->unsignedBigInteger('created_by');
        $t->unsignedBigInteger('sub_topic_id')->nullable();
        $t->unsignedBigInteger('topic_id')->nullable();
        $t->unsignedBigInteger('chapter_id')->nullable();
        $t->unsignedBigInteger('course_id')->nullable();
        $t->string('title');
        $t->text('description')->nullable();
        $t->string('type')->default('document');
        $t->string('file_path')->nullable();
        $t->string('file_url')->nullable();
        $t->integer('file_size')->nullable();
        $t->string('mime_type')->nullable();
        $t->boolean('is_active')->default(true);
        $t->boolean('is_recommended')->default(false);
        $t->integer('view_count')->default(0);
        $t->integer('download_count')->default(0);
        $t->json('metadata')->nullable();
        $t->timestamps();
        $t->softDeletes();
    });
    echo "CREATED: study_materials\n";
}

// Fix study_plan_notifications - add student_id column if missing
if ($schema->hasTable('study_plan_notifications') && !$schema->hasColumn('study_plan_notifications', 'student_id')) {
    $schema->table('study_plan_notifications', function($t) {
        $t->unsignedBigInteger('student_id')->nullable()->after('id');
    });
    echo "ADDED: study_plan_notifications.student_id\n";
}

// Fix study_sessions - add student_id column if missing
if ($schema->hasTable('study_sessions') && !$schema->hasColumn('study_sessions', 'student_id')) {
    $schema->table('study_sessions', function($t) {
        $t->unsignedBigInteger('student_id')->nullable()->after('id');
    });
    echo "ADDED: study_sessions.student_id\n";
}

// Add soft_deletes to study_sessions if missing
if ($schema->hasTable('study_sessions') && !$schema->hasColumn('study_sessions', 'deleted_at')) {
    $schema->table('study_sessions', function($t) {
        $t->softDeletes();
    });
    echo "ADDED: study_sessions.deleted_at\n";
}

// Add status to study_quizzes if missing
if ($schema->hasTable('study_quizzes') && !$schema->hasColumn('study_quizzes', 'status')) {
    $schema->table('study_quizzes', function($t) {
        $t->string('status')->default('pending')->after('total_questions');
    });
    echo "ADDED: study_quizzes.status\n";
}

// Create payment_settings table if missing (for payment-accounts)
if (!$schema->hasTable('payment_settings')) {
    $schema->create('payment_settings', function($t) {
        $t->id();
        $t->string('name');
        $t->string('type')->default('mobile_money');
        $t->string('account_number')->nullable();
        $t->string('account_name')->nullable();
        $t->string('bank_name')->nullable();
        $t->boolean('is_active')->default(true);
        $t->timestamps();
    });
    echo "CREATED: payment_settings\n";
}

// Create plans table if missing
if (!$schema->hasTable('plans')) {
    $schema->create('plans', function($t) {
        $t->id();
        $t->string('name');
        $t->string('slug')->unique();
        $t->decimal('price', 10, 2)->default(0);
        $t->text('description')->nullable();
        $t->boolean('is_active')->default(true);
        $t->json('features')->nullable();
        $t->timestamps();
    });
    echo "CREATED: plans\n";
}

// Create subscriptions table if missing
if (!$schema->hasTable('subscriptions')) {
    $schema->create('subscriptions', function($t) {
        $t->id();
        $t->unsignedBigInteger('user_id');
        $t->unsignedBigInteger('plan_id');
        $t->string('status')->default('active');
        $t->timestamp('starts_at')->nullable();
        $t->timestamp('expires_at')->nullable();
        $t->timestamps();
    });
    echo "CREATED: subscriptions\n";
}

echo "Done fixing schemas\n";
