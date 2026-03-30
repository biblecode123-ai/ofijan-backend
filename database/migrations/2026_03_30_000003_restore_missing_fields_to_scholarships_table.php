<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('scholarships', function (Blueprint $table) {
            // Restore fields that were accidentally dropped in the redesign
            if (!Schema::hasColumn('scholarships', 'is_fully_funded')) {
                $table->boolean('is_fully_funded')->nullable()->default(false)->after('education_level');
            }
            if (!Schema::hasColumn('scholarships', 'max_applicants')) {
                $table->integer('max_applicants')->nullable()->after('is_fully_funded');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('scholarships', function (Blueprint $table) {
            $table->dropColumn(['is_fully_funded', 'max_applicants']);
        });
    }
};
