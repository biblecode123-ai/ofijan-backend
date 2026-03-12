<?php

use Illuminate\Database\Migrations\Migration;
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
        // Check if created_at column doesn't exist, then add it
        $columns = DB::select('SHOW COLUMNS FROM exam_attempts LIKE "%_at"');

        if (count($columns) === 0) {
            DB::statement('ALTER TABLE exam_attempts 
                ADD COLUMN created_at TIMESTAMP NULL, 
                ADD COLUMN updated_at TIMESTAMP NULL');
        }

        // Check if student_id is not nullable, then make it nullable
        $studentIdColumn = DB::select('SHOW COLUMNS FROM exam_attempts WHERE Field = "student_id"');

        if (! empty($studentIdColumn) && strpos($studentIdColumn[0]->Type, 'null') === false) {
            DB::statement('ALTER TABLE exam_attempts MODIFY student_id BIGINT UNSIGNED NULL');
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // No need to revert - this is a fix migration
    }
};
