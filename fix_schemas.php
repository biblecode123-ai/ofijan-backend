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
        $t->dateTime('start_date')->nullable();
        $t->dateTime('end_date')->nullable();
        $t->timestamp('starts_at')->nullable();
        $t->timestamp('expires_at')->nullable();
        $t->string('status')->default('active');
        $t->string('source')->default('payment');
        $t->unsignedBigInteger('created_by')->nullable();
        $t->unsignedBigInteger('subscription_payment_id')->nullable();
        $t->timestamps();
        $t->softDeletes();
    });
    echo "CREATED: subscriptions\n";
} else {
    if (!$schema->hasColumn('subscriptions', 'start_date')) {
        $schema->table('subscriptions', function($t) { $t->dateTime('start_date')->nullable(); });
    }
    if (!$schema->hasColumn('subscriptions', 'end_date')) {
        $schema->table('subscriptions', function($t) { $t->dateTime('end_date')->nullable(); });
    }
    if (!$schema->hasColumn('subscriptions', 'source')) {
        $schema->table('subscriptions', function($t) { $t->string('source')->default('payment'); });
    }
    if (!$schema->hasColumn('subscriptions', 'created_by')) {
        $schema->table('subscriptions', function($t) { $t->unsignedBigInteger('created_by')->nullable(); });
    }
    if (!$schema->hasColumn('subscriptions', 'subscription_payment_id')) {
        $schema->table('subscriptions', function($t) { $t->unsignedBigInteger('subscription_payment_id')->nullable(); });
    }
}

// Create approved_payments table if missing
if (!$schema->hasTable('approved_payments')) {
    $schema->create('approved_payments', function($t) {
        $t->id();
        $t->unsignedBigInteger('payment_request_id');
        $t->unsignedBigInteger('user_id');
        $t->unsignedBigInteger('subscription_id')->nullable();
        $t->unsignedBigInteger('plan_id')->nullable();
        $t->decimal('amount', 10, 2)->default(0);
        $t->string('payment_method')->nullable();
        $t->string('transaction_id')->nullable();
        $t->unsignedBigInteger('approved_by')->nullable();
        $t->dateTime('approved_at')->nullable();
        $t->string('plan_name')->nullable();
        $t->decimal('plan_price', 10, 2)->default(0);
        $t->timestamps();
    });
    echo "CREATED: approved_payments\n";
}

// Create payment_audit_logs table if missing
if (!$schema->hasTable('payment_audit_logs')) {
    $schema->create('payment_audit_logs', function($t) {
        $t->id();
        $t->unsignedBigInteger('payment_id');
        $t->unsignedBigInteger('actor_id')->nullable();
        $t->string('actor_type')->default('system');
        $t->string('event');
        $t->string('old_status')->nullable();
        $t->string('new_status')->nullable();
        $t->text('notes')->nullable();
        $t->json('metadata')->nullable();
        $t->timestamp('created_at')->useCurrent();
    });
    echo "CREATED: payment_audit_logs\n";
}

echo "Done fixing schemas\n";
