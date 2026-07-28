<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tutor_profiles', function (Blueprint $table) {
            // Personal info not already in users table
            $table->string('phone')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();

            // Education
            $table->string('university')->nullable();
            $table->string('education_level')->nullable();
            $table->string('field_of_study')->nullable();
            $table->year('graduation_year')->nullable();

            // Teaching mode
            $table->enum('teaching_mode', ['online', 'physical', 'both'])->default('both');

            // GPS Location
            $table->decimal('gps_latitude', 10, 8)->nullable();
            $table->decimal('gps_longitude', 11, 8)->nullable();
            $table->unsignedInteger('travel_radius_km')->nullable();
            $table->string('country')->nullable();
            $table->string('region')->nullable();
            $table->string('city')->nullable();
            $table->string('area')->nullable();

            // Pricing
            $table->decimal('hourly_rate', 10, 2)->nullable();
            $table->string('currency', 3)->default('ETB');
            $table->unsignedInteger('min_session_duration_minutes')->default(60);

            // Rating (computed)
            $table->decimal('average_rating', 3, 2)->default(0);
            $table->unsignedInteger('total_reviews')->default(0);
            $table->unsignedInteger('total_sessions')->default(0);
            $table->unsignedInteger('years_experience')->default(0);

            // Application link
            $table->foreignId('tutor_application_id')->nullable()->constrained()->nullOnDelete();

            // Indexes for search/matching
            $table->index('status');
            $table->index('teaching_mode');
            $table->index('hourly_rate');
            $table->index('average_rating');
            $table->index(['gps_latitude', 'gps_longitude']);
        });
    }

    public function down(): void
    {
        Schema::table('tutor_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'phone', 'date_of_birth', 'gender',
                'university', 'education_level', 'field_of_study', 'graduation_year',
                'teaching_mode',
                'gps_latitude', 'gps_longitude', 'travel_radius_km',
                'country', 'region', 'city', 'area',
                'hourly_rate', 'currency', 'min_session_duration_minutes',
                'average_rating', 'total_reviews', 'total_sessions', 'years_experience',
                'tutor_application_id',
            ]);
        });
    }
};
