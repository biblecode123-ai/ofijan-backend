<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Optional league assignment for a quiz engine quiz.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quiz_engine_quizzes', function (Blueprint $table) {
            $table->unsignedBigInteger('league_id')->nullable()->after('description');
            $table->foreign('league_id')->references('id')->on('leagues')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('quiz_engine_quizzes', function (Blueprint $table) {
            $table->dropForeign(['league_id']);
            $table->dropColumn('league_id');
        });
    }
};
