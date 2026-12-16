<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * One row per question review package downloaded, so the quality dashboard
 * can show how many questions were sent out for AI processing.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('question_review_exports')) {
            return;
        }
        Schema::create('question_review_exports', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('department_id');
            $table->string('batch_code', 60);
            $table->char('package_id', 36);
            $table->unsignedInteger('page_number')->default(1);
            $table->unsignedInteger('question_count')->default(0);
            $table->json('filters')->nullable();
            $table->unsignedBigInteger('exported_by')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->index(['department_id', 'created_at'], 'qre_department_created_index');
            $table->unique('package_id', 'qre_package_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('question_review_exports');
    }
};
