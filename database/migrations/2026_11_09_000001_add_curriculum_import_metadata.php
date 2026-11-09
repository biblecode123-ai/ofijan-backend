<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            if (!Schema::hasColumn('courses', 'learning_objectives_source_text')) {
                $table->longText('learning_objectives_source_text')->nullable();
            }
            if (!Schema::hasColumn('courses', 'source_outline_text')) {
                $table->longText('source_outline_text')->nullable();
            }
        });

        Schema::table('course_department', function (Blueprint $table) {
            $columns = [
                'year_level' => fn () => $table->unsignedTinyInteger('year_level')->nullable(),
                'semester' => fn () => $table->unsignedTinyInteger('semester')->nullable(),
                'ects' => fn () => $table->unsignedSmallInteger('ects')->nullable(),
                'course_category' => fn () => $table->string('course_category', 40)->nullable(),
                'contact_hours' => fn () => $table->unsignedSmallInteger('contact_hours')->nullable(),
                'lecture_hours' => fn () => $table->unsignedSmallInteger('lecture_hours')->nullable(),
                'tutorial_hours' => fn () => $table->unsignedSmallInteger('tutorial_hours')->nullable(),
                'prerequisites_source_text' => fn () => $table->text('prerequisites_source_text')->nullable(),
                'curriculum_edition' => fn () => $table->string('curriculum_edition', 80)->nullable(),
                'source_document' => fn () => $table->string('source_document')->nullable(),
                'source_pages' => fn () => $table->json('source_pages')->nullable(),
            ];
            foreach ($columns as $name => $add) {
                if (!Schema::hasColumn('course_department', $name)) {
                    $add();
                }
            }
        });

        Schema::table('chapters', function (Blueprint $table) {
            if (!Schema::hasColumn('chapters', 'source_number')) {
                $table->string('source_number', 30)->nullable();
            }
            if (!Schema::hasColumn('chapters', 'source_label')) {
                $table->string('source_label', 30)->nullable();
            }
        });

        Schema::table('topics', function (Blueprint $table) {
            if (!Schema::hasColumn('topics', 'source_number')) {
                $table->string('source_number', 30)->nullable();
            }
        });

        Schema::table('sub_topics', function (Blueprint $table) {
            if (!Schema::hasColumn('sub_topics', 'source_number')) {
                $table->string('source_number', 30)->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('sub_topics', function (Blueprint $table) {
            if (Schema::hasColumn('sub_topics', 'source_number')) {
                $table->dropColumn('source_number');
            }
        });
        Schema::table('topics', function (Blueprint $table) {
            if (Schema::hasColumn('topics', 'source_number')) {
                $table->dropColumn('source_number');
            }
        });
        Schema::table('chapters', function (Blueprint $table) {
            $drop = array_values(array_filter(['source_number', 'source_label'], fn ($c) => Schema::hasColumn('chapters', $c)));
            if ($drop) $table->dropColumn($drop);
        });
        Schema::table('course_department', function (Blueprint $table) {
            $names = ['year_level','semester','ects','course_category','contact_hours','lecture_hours','tutorial_hours','prerequisites_source_text','curriculum_edition','source_document','source_pages'];
            $drop = array_values(array_filter($names, fn ($c) => Schema::hasColumn('course_department', $c)));
            if ($drop) $table->dropColumn($drop);
        });
        Schema::table('courses', function (Blueprint $table) {
            $drop = array_values(array_filter(['learning_objectives_source_text', 'source_outline_text'], fn ($c) => Schema::hasColumn('courses', $c)));
            if ($drop) $table->dropColumn($drop);
        });
    }
};
