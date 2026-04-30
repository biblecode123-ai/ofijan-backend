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
        Schema::create('telegram_scholarship_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('scholarship_id')->constrained('scholarships', 'id', 'tsn_scholarship_id_foreign')->cascadeOnDelete();
            $table->foreignId('scholarship_type_id')->nullable()->constrained('scholarship_types', 'id', 'tsn_scholarship_type_id_foreign')->nullOnDelete();
            $table->enum('notification_type', ['new_scholarship', 'deadline_reminder', 'deadline_alert', 'application_reminder', 'status_update', 'promotional']);
            $table->text('message_template');
            $table->text('custom_message')->nullable();
            $table->enum('target_audience', ['all', 'subscribed', 'specific_users', 'by_preference', 'by_type']);
            $table->json('target_user_ids')->nullable();
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->enum('priority', ['low', 'normal', 'high', 'urgent'])->default('normal');
            $table->enum('status', ['pending', 'sent', 'failed', 'cancelled'])->default('pending');
            $table->foreignId('sent_by')->constrained('users')->cascadeOnDelete();
            $table->boolean('include_scholarship_details')->default(true);
            $table->boolean('include_deadline_info')->default(true);
            $table->boolean('include_application_link')->default(true);
            $table->json('metadata')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('telegram_scholarship_notifications');
    }
};
