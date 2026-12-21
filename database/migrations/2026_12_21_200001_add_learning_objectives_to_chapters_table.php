<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Chapters had no learning_objectives column, although the Chapter model,
 * the curriculum export and the curriculum importer all use one. Adds it
 * (nullable JSON, add-only). The importer works without this column too; it
 * then simply leaves chapter objectives out.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('chapters') && !Schema::hasColumn('chapters', 'learning_objectives')) {
            Schema::table('chapters', function (Blueprint $table) {
                $table->json('learning_objectives')->nullable()->after('description');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('chapters') && Schema::hasColumn('chapters', 'learning_objectives')) {
            Schema::table('chapters', function (Blueprint $table) {
                $table->dropColumn('learning_objectives');
            });
        }
    }
};
