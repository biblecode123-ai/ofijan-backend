<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('exam_attempt_question_snapshots', function (Blueprint $table) {
            $table->string('answer_status', 16)->nullable()->after('difficulty');
        });
    }

    public function down(): void
    {
        Schema::table('exam_attempt_question_snapshots', function (Blueprint $table) {
            $table->dropColumn('answer_status');
        });
    }
};
