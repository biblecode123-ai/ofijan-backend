<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Add points column to exam_questions if it doesn't exist
        $columns = DB::select('SHOW COLUMNS FROM exam_questions LIKE "points"');

        if (count($columns) === 0) {
            DB::statement('ALTER TABLE exam_questions ADD COLUMN points INT NULL DEFAULT 1');
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement('ALTER TABLE exam_questions DROP COLUMN IF EXISTS points');
    }
};
