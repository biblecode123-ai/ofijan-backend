<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Programs a university teaches (e.g. "BSc Nursing", "Doctor of Medicine").
 *
 * Separate from `academic_programs`, which belongs to an exam department and
 * records what a registered student is enrolled in. These rows describe the
 * public university profile page and are managed from the CMS (form or JSON
 * import).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('university_programs')) {
            return;
        }

        Schema::create('university_programs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('university_id')->constrained('universities')->cascadeOnDelete();
            $table->foreignId('campus_id')->nullable()->constrained('campuses')->nullOnDelete();
            $table->string('name');
            // College / faculty / school the program sits under.
            $table->string('college')->nullable();
            // Certificate, Diploma, Bachelor, Master, PhD, Specialty
            $table->string('degree_level', 30)->default('Bachelor');
            // ["Regular", "Extension", "Weekend", "Summer", "Distance", "Online"]
            $table->json('study_modes')->nullable();
            $table->decimal('duration_years', 3, 1)->nullable();
            $table->text('description')->nullable();
            $table->text('admission_requirements')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['university_id', 'sort_order'], 'idx_university_programs_univ_sort');
            $table->index('degree_level', 'idx_university_programs_level');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('university_programs');
    }
};
