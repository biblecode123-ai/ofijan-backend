<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('autosave_settings', function (Blueprint $table) {
            $table->id();
            $table->string('scope')->default('global'); // 'global' or 'exam_id'
            $table->unsignedBigInteger('scope_id')->nullable(); // exam_id if scope is exam-specific
            $table->boolean('time_based_enabled')->default(true);
            $table->unsignedInteger('time_interval_seconds')->default(300); // 5 minutes default
            $table->boolean('answer_count_enabled')->default(true);
            $table->unsignedInteger('answer_count_threshold')->default(5); // 5 answers default
            $table->unsignedInteger('max_batch_size')->default(50); // Maximum answers per batch
            $table->unsignedInteger('max_concurrent_requests')->default(1); // Max concurrent syncs per attempt
            $table->unsignedInteger('min_sync_interval_seconds')->default(30); // Minimum time between syncs
            $table->unsignedInteger('retry_max_attempts')->default(5);
            $table->unsignedInteger('retry_initial_delay_ms')->default(1000);
            $table->unsignedInteger('retry_max_delay_ms')->default(30000);
            $table->boolean('active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            // Ensure only one active global setting
            $table->unique(['scope', 'scope_id'], 'unique_scope');

            // Indexes for common queries
            $table->index(['scope', 'scope_id']);
            $table->index('active');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('autosave_settings');
    }
};
