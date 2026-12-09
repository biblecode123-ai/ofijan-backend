<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Academic programs and admission batches are distinct concepts:
 * a program belongs to a department, a batch records the intake the student was
 * admitted with. The batch is stored on the enrollment (never on `users`) so
 * promotion can change the level while the original batch stays intact.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'student_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('student_id', 50)->nullable()->unique()->after('name');
            });
        }

        if (! Schema::hasTable('academic_programs')) {
            Schema::create('academic_programs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('department_id')->constrained('departments')->cascadeOnDelete();
                $table->string('name');
                $table->string('code', 30);
                $table->string('level_type', 50)->nullable();
                $table->unsignedTinyInteger('duration_years')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
                $table->softDeletes();

                $table->unique(['department_id', 'code']);
            });
        }

        if (! Schema::hasTable('admission_batches')) {
            Schema::create('admission_batches', function (Blueprint $table) {
                $table->id();
                $table->string('name', 100);
                $table->string('academic_year', 20)->nullable();
                $table->unsignedSmallInteger('intake_year')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();

                $table->unique('name');
            });
        }

        if (! Schema::hasColumn('student_enrollments', 'academic_program_id')) {
            Schema::table('student_enrollments', function (Blueprint $table) {
                $table->foreignId('academic_program_id')->nullable()->after('department_id')
                    ->constrained('academic_programs')->nullOnDelete();
            });
        }

        if (! Schema::hasColumn('student_enrollments', 'admission_batch_id')) {
            Schema::table('student_enrollments', function (Blueprint $table) {
                $table->foreignId('admission_batch_id')->nullable()->after('academic_program_id')
                    ->constrained('admission_batches')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('student_enrollments', 'admission_batch_id')) {
            Schema::table('student_enrollments', function (Blueprint $table) {
                $table->dropConstrainedForeignId('admission_batch_id');
            });
        }

        if (Schema::hasColumn('student_enrollments', 'academic_program_id')) {
            Schema::table('student_enrollments', function (Blueprint $table) {
                $table->dropConstrainedForeignId('academic_program_id');
            });
        }

        Schema::dropIfExists('admission_batches');
        Schema::dropIfExists('academic_programs');
    }
};
