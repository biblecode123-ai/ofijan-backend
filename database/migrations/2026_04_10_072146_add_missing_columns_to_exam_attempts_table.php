<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('exam_attempts', function (Blueprint $table) {
            $table->foreignId('exam_mode_id')->nullable()->constrained('exam_modes')->nullOnDelete();
            $table->integer('total_questions')->nullable()->after('score');
            $table->integer('wrong_answers')->nullable()->after('correct_answers');
        });
    }

    public function down()
    {
        Schema::table('exam_attempts', function (Blueprint $table) {
            $table->dropForeign(['exam_mode_id']);
            $table->dropColumn(['exam_mode_id', 'total_questions', 'wrong_answers']);
        });
    }
};