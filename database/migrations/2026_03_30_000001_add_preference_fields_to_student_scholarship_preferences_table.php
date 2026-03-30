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
        Schema::table('student_scholarship_preferences', function (Blueprint $table) {
            $table->decimal('preferred_amount_min', 12, 2)->nullable()->after('scholarship_type_id');
            $table->decimal('preferred_amount_max', 12, 2)->nullable()->after('preferred_amount_min');
            $table->string('preferred_currency', 10)->default('USD')->after('preferred_amount_max');
            $table->string('preferred_deadline_range', 50)->nullable()->after('preferred_currency');
            $table->string('preferred_location')->nullable()->after('preferred_deadline_range');
            $table->string('preferred_study_field')->nullable()->after('preferred_location');
            $table->string('preferred_education_level', 50)->nullable()->after('preferred_study_field');
            $table->json('notification_preferences')->nullable()->after('preferred_education_level');
            $table->boolean('application_reminder_enabled')->default(true)->after('notification_preferences');
            $table->boolean('deadline_alert_enabled')->default(true)->after('application_reminder_enabled');
            $table->boolean('new_scholarship_alert_enabled')->default(true)->after('deadline_alert_enabled');
            $table->boolean('auto_apply_enabled')->default(false)->after('new_scholarship_alert_enabled');
            $table->json('metadata')->nullable()->after('auto_apply_enabled');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('student_scholarship_preferences', function (Blueprint $table) {
            $table->dropColumn([
                'preferred_amount_min',
                'preferred_amount_max',
                'preferred_currency',
                'preferred_deadline_range',
                'preferred_location',
                'preferred_study_field',
                'preferred_education_level',
                'notification_preferences',
                'application_reminder_enabled',
                'deadline_alert_enabled',
                'new_scholarship_alert_enabled',
                'auto_apply_enabled',
                'metadata',
            ]);
        });
    }
};
