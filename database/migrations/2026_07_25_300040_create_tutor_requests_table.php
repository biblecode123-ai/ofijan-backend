<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tutor_requests', function (Blueprint $table) {
            $table->id();

            // Requester Contact (no auth required)
            $table->string('requester_full_name');
            $table->string('requester_phone');
            $table->string('requester_email')->nullable();

            // Learning Information
            $table->string('subject');
            $table->string('grade_level');
            $table->string('learning_goal'); // entrance_exam, exit_exam, coe, school_exam, university_course, other
            $table->text('learning_goal_other')->nullable();

            // Teaching Mode
            $table->enum('teaching_mode', ['online', 'physical', 'both']);

            // Physical Location (required if mode is physical or both)
            $table->decimal('gps_latitude', 10, 8)->nullable();
            $table->decimal('gps_longitude', 11, 8)->nullable();
            $table->string('country')->nullable();
            $table->string('region')->nullable();
            $table->string('city')->nullable();
            $table->string('area')->nullable();
            $table->text('address')->nullable();

            // Schedule Preferences
            $table->json('preferred_days')->nullable(); // ["monday","wednesday","friday"]
            $table->time('preferred_start_time')->nullable();
            $table->time('preferred_end_time')->nullable();
            $table->unsignedInteger('hours_per_week')->nullable();

            // Budget
            $table->decimal('min_budget_hour', 10, 2)->nullable();
            $table->decimal('max_budget_hour', 10, 2)->nullable();

            // Additional Notes
            $table->text('additional_notes')->nullable();

            // Status
            $table->string('status')->default('pending'); // pending, matched, assigned, completed, cancelled
            $table->text('admin_notes')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index('status');
            $table->index('subject');
            $table->index('grade_level');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tutor_requests');
    }
};
