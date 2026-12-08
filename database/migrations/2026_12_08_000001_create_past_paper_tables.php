<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Past papers: exit-exam screenshots grouped into sets per department.
 * The first `free_count` questions of a set are public (text + image, indexed
 * by search engines); the rest are Premium for that department.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('past_paper_sets')) {
            Schema::create('past_paper_sets', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('department_id')->index();
                // Clean display name (the departments table has legacy names like "A || B || C").
                $table->string('department_label')->nullable();
                $table->string('slug', 191)->unique();
                $table->string('title');
                $table->unsignedSmallInteger('year_ec')->index();
                $table->string('year_gc', 16)->nullable();
                $table->string('kind', 40)->default('exit-exam-mock');
                $table->string('variant', 20)->nullable();
                $table->string('source_folder')->nullable();
                $table->unsignedSmallInteger('question_count')->default(0);
                $table->unsignedSmallInteger('free_count')->default(10);
                $table->boolean('is_published')->default(true)->index();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('past_paper_questions')) {
            Schema::create('past_paper_questions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('past_paper_set_id')->constrained('past_paper_sets')->cascadeOnDelete();
                $table->unsignedSmallInteger('number');
                $table->boolean('is_free')->default(false)->index();
                // Clean text (free questions only) — what Google and AI assistants read.
                $table->text('question_text')->nullable();
                $table->json('options')->nullable();
                $table->timestamps();
                $table->unique(['past_paper_set_id', 'number']);
            });
        }

        if (! Schema::hasTable('past_paper_images')) {
            Schema::create('past_paper_images', function (Blueprint $table) {
                $table->id();
                $table->foreignId('past_paper_question_id')->constrained('past_paper_questions')->cascadeOnDelete();
                $table->unsignedTinyInteger('position')->default(1);
                // Relative path on the `local` (private) disk; free images are also copied to `public`.
                $table->string('path');
                $table->string('mime', 40);
                $table->unsignedInteger('width')->nullable();
                $table->unsignedInteger('height')->nullable();
                $table->unsignedInteger('bytes')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('past_paper_images');
        Schema::dropIfExists('past_paper_questions');
        Schema::dropIfExists('past_paper_sets');
    }
};
