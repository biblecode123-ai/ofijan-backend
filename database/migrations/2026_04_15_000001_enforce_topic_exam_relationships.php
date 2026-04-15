<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Enforces referential integrity between topics, questions, and exams:
     * - Each question MUST belong to a topic (NOT NULL)
     * - Each question MUST belong to an exam (NOT NULL)
     * - Cascading deletes maintain data consistency
     */
    public function up(): void
    {
        // Step 1: Delete orphaned questions (questions without exam or topic)
        // These violate the business rules and cannot be properly associated
        DB::statement("DELETE FROM questions WHERE exam_id IS NULL OR topic_id IS NULL");

        // Step 2: Modify questions table to enforce NOT NULL constraints
        Schema::table('questions', function (Blueprint $table) {
            // Drop existing nullable foreign key for exam_id
            $table->dropForeign(['exam_id']);
            $table->dropColumn('exam_id');
        });

        // Step 3: Re-add exam_id as NOT NULL with foreign key constraint
        Schema::table('questions', function (Blueprint $table) {
            $table->foreignId('exam_id')
                ->constrained('exams')
                ->cascadeOnDelete()
                ->after('id');
        });

        // Step 4: Modify topic_id to be NOT NULL
        // First drop the existing foreign key
        Schema::table('questions', function (Blueprint $table) {
            $table->dropForeign(['topic_id']);
        });

        // Step 5: Re-add topic_id as NOT NULL with foreign key constraint
        Schema::table('questions', function (Blueprint $table) {
            $table->foreignId('topic_id')
                ->constrained('topics')
                ->cascadeOnDelete()
                ->after('exam_id');
        });

        // Step 6: Ensure order_number has proper default
        Schema::table('questions', function (Blueprint $table) {
            $table->integer('order_number')->default(0)->change();
        });

        // Step 7: Create a trigger or use application-level validation
        // Note: MySQL/MariaDB trigger to prevent topic deletion if it has questions
        // This is done at application level in Laravel for cross-database compatibility
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Restore nullable constraints (not recommended for production with data)
        Schema::table('questions', function (Blueprint $table) {
            $table->dropForeign(['exam_id']);
            $table->dropColumn('exam_id');
        });

        Schema::table('questions', function (Blueprint $table) {
            $table->dropForeign(['topic_id']);
        });

        // Re-add as nullable (original state)
        Schema::table('questions', function (Blueprint $table) {
            $table->foreignId('exam_id')
                ->nullable()
                ->constrained('exams')
                ->cascadeOnDelete()
                ->after('id');
        });

        Schema::table('questions', function (Blueprint $table) {
            $table->foreignId('topic_id')
                ->nullable()
                ->constrained('topics')
                ->cascadeOnDelete()
                ->after('exam_id');
        });
    }
};
