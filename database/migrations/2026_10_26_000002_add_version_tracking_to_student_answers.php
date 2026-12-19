<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Clean up duplicate student_answers before adding unique constraint
        \Illuminate\Support\Facades\DB::statement('
            DELETE sa1 FROM student_answers sa1
            JOIN student_answers sa2 
            WHERE sa1.id < sa2.id 
            AND sa1.attempt_id = sa2.attempt_id 
            AND sa1.question_id = sa2.question_id
        ');

        Schema::table('student_answers', function (Blueprint $table) {
            // Add version tracking to prevent stale writes
            if (!Schema::hasColumn('student_answers', 'version')) {
                $table->unsignedInteger('version')->default(1)->after('id');
            }
            if (!Schema::hasColumn('student_answers', 'last_synced_at')) {
                $table->timestamp('last_synced_at')->nullable()->after('answered_at');
            }

            // Add unique constraint for upsert
            $table->unique(['attempt_id', 'question_id'], 'unique_attempt_question');

            // Index for sync queries
            $table->index(['attempt_id', 'last_synced_at']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('student_answers', function (Blueprint $table) {
            $table->dropUnique('unique_attempt_question');
            $table->dropIndex(['attempt_id', 'last_synced_at']);
            $table->dropColumn(['version', 'last_synced_at']);
        });
    }
};
