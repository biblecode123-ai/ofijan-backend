<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tutor_recommendations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tutor_request_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tutor_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignId('recommended_by')->nullable()->constrained('users')->nullOnDelete(); // null = system

            // Matching Scores
            $table->decimal('distance_km', 10, 2)->nullable();
            $table->decimal('subject_match_score', 5, 2)->nullable(); // 0-100
            $table->decimal('grade_match_score', 5, 2)->nullable(); // 0-100
            $table->decimal('availability_match_score', 5, 2)->nullable(); // 0-100
            $table->decimal('rating_score', 5, 2)->nullable(); // 0-100
            $table->decimal('experience_score', 5, 2)->nullable(); // 0-100
            $table->decimal('hourly_rate_fit_score', 5, 2)->nullable(); // 0-100
            $table->decimal('overall_score', 5, 2)->nullable(); // 0-100 composite

            // Tutor info at time of recommendation
            $table->decimal('hourly_rate', 10, 2)->nullable();
            $table->decimal('tutor_rating', 3, 2)->nullable();
            $table->unsignedInteger('years_experience')->nullable();

            // Requester preference
            $table->boolean('is_preferred_by_requester')->default(false);

            // Assignment
            $table->boolean('is_assigned')->default(false);
            $table->timestamp('assigned_at')->nullable();

            $table->timestamps();

            $table->index(['tutor_request_id', 'overall_score']);
            $table->index(['tutor_profile_id', 'tutor_request_id']);
            $table->unique(['tutor_request_id', 'tutor_profile_id'], 'tutor_recommendation_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tutor_recommendations');
    }
};
