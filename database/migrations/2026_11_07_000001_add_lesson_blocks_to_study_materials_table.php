<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('study_materials', function (Blueprint $table) {
            if (!Schema::hasColumn('study_materials', 'lesson_blocks')) {
                $table->longText('lesson_blocks')->nullable()->after('content');
            }
        });
    }

    public function down(): void
    {
        Schema::table('study_materials', function (Blueprint $table) {
            if (Schema::hasColumn('study_materials', 'lesson_blocks')) {
                $table->dropColumn('lesson_blocks');
            }
        });
    }
};
