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
     * @return void
     */
    public function up()
    {
        // Add 'manual' to the source_type enum using raw SQL to bypass doctrine/dbal requirement
        DB::statement("ALTER TABLE daily_quizzes MODIFY COLUMN source_type ENUM('exam', 'topic', 'new_question', 'manual') DEFAULT NULL");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("ALTER TABLE daily_quizzes MODIFY COLUMN source_type ENUM('exam', 'topic', 'new_question') DEFAULT NULL");
    }
};
