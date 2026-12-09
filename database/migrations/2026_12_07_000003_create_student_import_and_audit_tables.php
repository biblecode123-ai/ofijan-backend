<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Bulk import staging (batch + per-row results) and the administrative audit
 * trail for every student/assignment operation.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('student_import_batches')) {
            Schema::create('student_import_batches', function (Blueprint $table) {
                $table->id();
                $table->foreignId('admin_id')->constrained('users')->cascadeOnDelete();
                $table->string('source', 20)->default('csv'); // csv, xlsx, manual
                $table->string('original_filename')->nullable();
                $table->string('status', 20)->default('previewed'); // previewed, committed, failed
                $table->unsignedInteger('total_rows')->default(0);
                $table->unsignedInteger('valid_rows')->default(0);
                $table->unsignedInteger('invalid_rows')->default(0);
                $table->json('structure')->nullable();
                $table->timestamp('committed_at')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('student_import_rows')) {
            Schema::create('student_import_rows', function (Blueprint $table) {
                $table->id();
                $table->foreignId('student_import_batch_id')->constrained('student_import_batches')->cascadeOnDelete();
                $table->unsignedInteger('row_number');
                $table->string('student_id', 50)->nullable();
                $table->string('first_name')->nullable();
                $table->string('middle_name')->nullable();
                $table->string('last_name')->nullable();
                $table->string('gender', 20)->nullable();
                $table->string('email')->nullable();
                $table->string('phone_number', 30)->nullable();
                $table->string('status', 20)->default('pending'); // valid, invalid, imported, failed
                $table->json('errors')->nullable();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->json('payload')->nullable();
                $table->timestamps();

                $table->index(['student_import_batch_id', 'status']);
            });
        }

        if (! Schema::hasTable('student_admin_audits')) {
            Schema::create('student_admin_audits', function (Blueprint $table) {
                $table->id();
                $table->foreignId('admin_id')->constrained('users')->cascadeOnDelete();
                $table->string('action', 60);
                $table->string('entity_type', 60)->nullable();
                $table->unsignedBigInteger('entity_id')->nullable();
                $table->unsignedBigInteger('target_user_id')->nullable();
                $table->json('before')->nullable();
                $table->json('after')->nullable();
                $table->text('reason')->nullable();
                $table->string('ip_address', 45)->nullable();
                $table->timestamps();

                $table->index(['target_user_id', 'created_at']);
                $table->index(['action', 'created_at']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('student_admin_audits');
        Schema::dropIfExists('student_import_rows');
        Schema::dropIfExists('student_import_batches');
    }
};
