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
        Schema::table('student_answers', function (Blueprint $table) {
            // Add version tracking to prevent stale writes
            $table->unsignedInteger('version')->default(1)->after('id');
            $table->timestamp('last_synced_at')->nullable()->after('answered_at');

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
