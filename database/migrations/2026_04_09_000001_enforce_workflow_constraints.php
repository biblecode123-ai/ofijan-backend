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
        Schema::table("questions", function (Blueprint $table) {
            // Modify topic_id to be NOT NULL
            $table->unsignedBigInteger("topic_id")->nullable(false)->change();
            
            // Modify exam_id to be NOT NULL (assumes it already exists from 2026_04_04)
            $table->unsignedBigInteger("exam_id")->nullable(false)->change();
        });

        // 3. Adjust Exam Attempts table
        Schema::table("exam_attempts", function (Blueprint $table) {
            // Delete attempts without a student to ensure migration succeeds
            DB::table("exam_attempts")->whereNull("student_id")->delete();
            
            // Make student_id NOT NULL
            $table->unsignedBigInteger("student_id")->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table("questions", function (Blueprint $table) {
            $table->unsignedBigInteger("topic_id")->nullable(true)->change();
            $table->unsignedBigInteger("exam_id")->nullable(true)->change();
        });

        Schema::table("exam_attempts", function (Blueprint $table) {
            $table->unsignedBigInteger("student_id")->nullable(true)->change();
        });
    }
};
