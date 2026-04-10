<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Check if student_id column exists and rename to user_id
        if (Schema::hasColumn('student_activity_logs', 'student_id')) {
            Schema::table('student_activity_logs', function (Blueprint $table) {
                // Drop the foreign key first
                $table->dropForeign(['student_id']);
                // Rename the column
                $table->renameColumn('student_id', 'user_id');
                // Add foreign key back with new name
                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('student_activity_logs', 'user_id')) {
            Schema::table('student_activity_logs', function (Blueprint $table) {
                $table->dropForeign(['user_id']);
                $table->renameColumn('user_id', 'student_id');
                $table->foreign('student_id')->references('id')->on('users')->cascadeOnDelete();
            });
        }
    }
};