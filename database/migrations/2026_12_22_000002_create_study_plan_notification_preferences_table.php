<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('study_plan_notification_preferences')) {
            return;
        }

        Schema::create('study_plan_notification_preferences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->boolean('in_app_enabled')->default(true);
            $table->boolean('reminders_enabled')->default(true);
            $table->boolean('missed_task_enabled')->default(true);
            $table->unsignedSmallInteger('reminder_lead_minutes')->default(15);
            $table->time('quiet_hours_start')->nullable();
            $table->time('quiet_hours_end')->nullable();
            $table->boolean('daily_summary_enabled')->default(true);
            $table->boolean('weekly_summary_enabled')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('study_plan_notification_preferences');
    }
};
