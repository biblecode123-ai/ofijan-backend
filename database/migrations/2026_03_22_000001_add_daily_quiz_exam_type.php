<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Adds 'daily_quiz' to exam_type enum and is_daily_quiz column
     */
    public function up(): void
    {
        // Use raw SQL to modify enum column (bypasses Doctrine DBAL issues)
        DB::statement("ALTER TABLE exams MODIFY exam_type ENUM('normal', 'gaming', 'daily_quiz')");

        // Add is_daily_quiz boolean column for additional flexibility
        Schema::table('exams', function (Blueprint $table) {
            $table->boolean('is_daily_quiz')->default(false)->after('exam_type');
            $table->date('quiz_date')->nullable()->after('is_daily_quiz');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('exams', function (Blueprint $table) {
            // Remove the added columns
            $table->dropColumn(['is_daily_quiz', 'quiz_date']);
        });

        // Revert enum to original values
        DB::statement("ALTER TABLE exams MODIFY exam_type ENUM('normal', 'gaming')");
    }
};
