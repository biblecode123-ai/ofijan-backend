<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Cleanup orphaned questions
        // Delete questions without a valid topic or exam to ensure migration succeeds
        DB::table("questions")->whereNull("topic_id")->delete();
        
        // If exam_id column exists, delete questions with null exam_id
        if (Schema::hasColumn("questions", "exam_id")) {
            DB::table("questions")->whereNull("exam_id")->delete();
        }

        // 2. Adjust Questions table constraints
        // Use raw SQL to avoid Doctrine DBAL enum type issues
        \DB::statement("ALTER TABLE questions MODIFY COLUMN topic_id BIGINT UNSIGNED NOT NULL");
        \DB::statement("ALTER TABLE questions MODIFY COLUMN exam_id BIGINT UNSIGNED NOT NULL");

        // 3. Adjust Exam Attempts table
        Schema::table("exam_attempts", function (Blueprint $table) {
            // Delete attempts without a student to ensure migration succeeds
            DB::table("exam_attempts")->whereNull("student_id")->delete();
        });
        // Use raw SQL to avoid Doctrine DBAL enum type issues
        \DB::statement("ALTER TABLE exam_attempts MODIFY COLUMN student_id BIGINT UNSIGNED NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Use raw SQL to avoid Doctrine DBAL enum type issues
        \DB::statement("ALTER TABLE questions MODIFY COLUMN topic_id BIGINT UNSIGNED NULL");
        \DB::statement("ALTER TABLE questions MODIFY COLUMN exam_id BIGINT UNSIGNED NULL");
        \DB::statement("ALTER TABLE exam_attempts MODIFY COLUMN student_id BIGINT UNSIGNED NULL");
    }
};
