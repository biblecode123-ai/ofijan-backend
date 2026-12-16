<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Moderation record for student reviews (Admin > Student Testimonials).
 *
 * Adds nullable columns only, so existing rows and the public endpoints keep
 * working: a review with rejected_at set is "rejected"; the first admin edit
 * keeps the student's own words in original_testimonial.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_testimonials', function (Blueprint $table) {
            if (! Schema::hasColumn('student_testimonials', 'rejected_at')) {
                $table->timestamp('rejected_at')->nullable()->after('is_featured');
            }
            if (! Schema::hasColumn('student_testimonials', 'reviewed_by')) {
                $table->unsignedBigInteger('reviewed_by')->nullable()->after('rejected_at');
            }
            if (! Schema::hasColumn('student_testimonials', 'reviewed_at')) {
                $table->timestamp('reviewed_at')->nullable()->after('reviewed_by');
            }
            if (! Schema::hasColumn('student_testimonials', 'original_testimonial')) {
                $table->text('original_testimonial')->nullable()->after('testimonial');
            }
            if (! Schema::hasColumn('student_testimonials', 'edited_by')) {
                $table->unsignedBigInteger('edited_by')->nullable()->after('reviewed_at');
            }
            if (! Schema::hasColumn('student_testimonials', 'edited_at')) {
                $table->timestamp('edited_at')->nullable()->after('edited_by');
            }
        });
    }

    public function down(): void
    {
        Schema::table('student_testimonials', function (Blueprint $table) {
            foreach (['edited_at', 'edited_by', 'original_testimonial', 'reviewed_at', 'reviewed_by', 'rejected_at'] as $column) {
                if (Schema::hasColumn('student_testimonials', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
