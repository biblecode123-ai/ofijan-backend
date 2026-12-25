<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('exams', function (Blueprint $table) {
            $table->string('seo_title', 255)->nullable()->after('exam_title');
            $table->text('seo_description')->nullable()->after('seo_title');
            $table->string('seo_slug', 255)->nullable()->unique()->after('seo_description');
        });
    }

    public function down(): void
    {
        Schema::table('exams', function (Blueprint $table) {
            $table->dropUnique(['seo_slug']);
            $table->dropColumn(['seo_title', 'seo_description', 'seo_slug']);
        });
    }
};
