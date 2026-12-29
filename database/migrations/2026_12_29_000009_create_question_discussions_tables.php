<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('question_discussions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_id')->constrained('questions')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('question_discussions')->nullOnDelete();
            $table->text('body');
            $table->string('category', 32)->default('discussion');
            $table->string('status', 20)->default('published');
            $table->boolean('is_pinned')->default(false);
            $table->boolean('is_official_answer')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['question_id', 'status', 'created_at'], 'qdisc_question_status_created_idx');
            $table->index(['parent_id', 'status', 'created_at'], 'qdisc_parent_status_created_idx');
            $table->index(['user_id', 'created_at'], 'qdisc_user_created_idx');
        });

        Schema::create('question_discussion_votes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('discussion_id')->constrained('question_discussions')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['discussion_id', 'user_id'], 'qdisc_votes_discussion_user_unique');
            $table->index(['user_id', 'created_at'], 'qdisc_votes_user_created_idx');
        });

        Schema::create('question_discussion_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('discussion_id')->constrained('question_discussions')->cascadeOnDelete();
            $table->foreignId('reported_by')->constrained('users')->cascadeOnDelete();
            $table->string('reason', 32);
            $table->text('details')->nullable();
            $table->string('status', 20)->default('pending');
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamps();

            $table->unique(['discussion_id', 'reported_by'], 'qdisc_reports_discussion_user_unique');
            $table->index(['status', 'created_at'], 'qdisc_reports_status_created_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('question_discussion_reports');
        Schema::dropIfExists('question_discussion_votes');
        Schema::dropIfExists('question_discussions');
    }
};
