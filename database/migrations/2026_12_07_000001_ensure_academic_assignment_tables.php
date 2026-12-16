<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The production database already carries the academic assignment tables
 * (they were created by migrations that are no longer in the tree), while a
 * fresh database does not. Create only what is missing so both converge on the
 * same schema and `migrate` stays runnable on either.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('academic_levels')) {
            Schema::create('academic_levels', function (Blueprint $table) {
                $table->id();
                $table->foreignId('department_id')->constrained('departments')->cascadeOnDelete();
                $table->string('name');
                $table->string('level_type', 50)->default('academic_level');
                $table->string('program_type', 50)->nullable();
                $table->unsignedInteger('display_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('academic_sections')) {
            Schema::create('academic_sections', function (Blueprint $table) {
                $table->id();
                $table->foreignId('academic_level_id')->constrained('academic_levels')->cascadeOnDelete();
                $table->string('name');
                $table->unsignedInteger('capacity')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('student_enrollments')) {
            Schema::create('student_enrollments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
                $table->foreignId('academic_level_id')->nullable()->constrained('academic_levels')->nullOnDelete();
                $table->foreignId('academic_section_id')->nullable()->constrained('academic_sections')->nullOnDelete();
                $table->string('academic_year')->nullable();
                $table->string('enrollment_status', 30)->default('active');
                $table->date('start_date')->nullable();
                $table->date('end_date')->nullable();
                $table->timestamps();
                $table->softDeletes();

                $table->index(['user_id', 'enrollment_status']);
            });
        }

        if (! Schema::hasTable('enrollment_histories')) {
            Schema::create('enrollment_histories', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->unsignedBigInteger('from_department_id')->nullable();
                $table->unsignedBigInteger('from_academic_level_id')->nullable();
                $table->unsignedBigInteger('from_academic_section_id')->nullable();
                $table->string('from_academic_year')->nullable();
                $table->unsignedBigInteger('to_department_id')->nullable();
                $table->unsignedBigInteger('to_academic_level_id')->nullable();
                $table->unsignedBigInteger('to_academic_section_id')->nullable();
                $table->string('to_academic_year')->nullable();
                $table->string('action_type', 30);
                $table->text('reason')->nullable();
                $table->date('effective_date')->nullable();
                $table->unsignedBigInteger('authorized_by')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        // Intentionally not dropped: the tables may pre-date this migration.
    }
};
