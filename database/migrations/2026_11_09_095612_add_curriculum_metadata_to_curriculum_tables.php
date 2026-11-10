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
        Schema::table('courses', function (Blueprint $table) {
            $table->string('ects')->nullable();
            $table->string('year_level')->nullable();
            $table->string('semester')->nullable();
            $table->string('category')->nullable(); // Course category
            $table->integer('lecture_hours')->nullable();
            $table->integer('tutorial_hours')->nullable();
            $table->integer('contact_hours')->nullable();
            $table->text('prerequisites')->nullable();
        });

        Schema::table('chapters', function (Blueprint $table) {
            $table->string('source_number')->nullable();
            $table->string('source_label')->nullable();
        });

        Schema::table('topics', function (Blueprint $table) {
            $table->string('source_number')->nullable();
        });

        Schema::table('sub_topics', function (Blueprint $table) {
            $table->string('source_number')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn(['ects', 'year_level', 'semester', 'category', 'lecture_hours', 'tutorial_hours', 'contact_hours', 'prerequisites']);
        });

        Schema::table('chapters', function (Blueprint $table) {
            $table->dropColumn(['source_number', 'source_label']);
        });

        Schema::table('topics', function (Blueprint $table) {
            $table->dropColumn(['source_number']);
        });

        Schema::table('sub_topics', function (Blueprint $table) {
            $table->dropColumn(['source_number']);
        });
    }
};
