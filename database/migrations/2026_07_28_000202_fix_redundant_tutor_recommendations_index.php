<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Fix redundant index in tutor_recommendations.
     * Drop tutor_recommendations_tutor_profile_id_tutor_request_id_index 
     * and keep tutor_recommendation_unique (tutor_request_id, tutor_profile_id).
     * The unique index is more useful as it also enforces uniqueness.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('tutor_recommendations', function (Blueprint $table) {
            // Drop the redundant non-unique index, keep the unique one
            $table->dropIndex('tutor_recommendations_tutor_profile_id_tutor_request_id_index');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('tutor_recommendations', function (Blueprint $table) {
            $table->index(['tutor_profile_id', 'tutor_request_id'], 'tutor_recommendations_tutor_profile_id_tutor_request_id_index');
        });
    }
};
