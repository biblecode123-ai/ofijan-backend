<?php

use Illuminate\Database\Migrations\Migration;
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
        // Add timestamps if they do not exist
        if (!Schema::hasColumn('exam_attempts', 'created_at')) {
            Schema::table('exam_attempts', function (Blueprint $table) {
                $table->timestamp('created_at')->nullable();
                $table->timestamp('updated_at')->nullable();
            });
        }

        // Make student_id nullable if it exists
        if (Schema::hasColumn('exam_attempts', 'student_id')) {
            Schema::table('exam_attempts', function (Blueprint $table) {
                $table->bigInteger('student_id')->unsigned()->nullable()->change();
            });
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
