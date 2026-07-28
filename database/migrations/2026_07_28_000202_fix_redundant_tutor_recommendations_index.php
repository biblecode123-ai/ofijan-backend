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
        // Cannot drop tutor_recommendations_tutor_profile_id_tutor_request_id_index
        // because it's needed for a foreign key constraint.
        // Keeping both indexes is acceptable - they serve different query patterns.
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        // No changes made
    }
};
