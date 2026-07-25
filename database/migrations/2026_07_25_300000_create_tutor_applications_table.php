<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tutor_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('status')->default('pending'); // pending, approved, rejected

            // Personal Information
            $table->string('full_name');
            $table->string('phone');
            $table->string('email');
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->date('date_of_birth')->nullable();

            // Education
            $table->string('university')->nullable();
            $table->string('education_level')->nullable(); // bachelor, master, phd, diploma
            $table->string('field_of_study')->nullable();
            $table->year('graduation_year')->nullable();

            // Teaching Preferences
            $table->json('subjects')->nullable(); // Array of subject names/IDs
            $table->json('grade_levels')->nullable(); // Array of grade levels
            $table->enum('teaching_mode', ['online', 'physical', 'both'])->default('physical');

            // Physical Teaching Location
            $table->decimal('gps_latitude', 10, 8)->nullable();
            $table->decimal('gps_longitude', 11, 8)->nullable();
            $table->string('country')->nullable();
            $table->string('region')->nullable();
            $table->string('city')->nullable();
            $table->string('area')->nullable();
            $table->unsignedInteger('travel_radius_km')->nullable();

            // Availability (stored as JSON for flexibility)
            $table->json('availability')->nullable(); // [{"day":"monday","start_time":"09:00","end_time":"17:00"}, ...]

            // Pricing
            $table->decimal('hourly_rate', 10, 2)->nullable();
            $table->string('currency', 3)->default('ETB');
            $table->unsignedInteger('min_session_duration_minutes')->default(60);

            // Review metadata
            $table->text('admin_notes')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index('status');
            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tutor_applications');
    }
};
