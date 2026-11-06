<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('study_materials', function (Blueprint $table) {
            if (!Schema::hasColumn('study_materials', 'parent_material_id')) {
                $table->foreignId('parent_material_id')
                    ->nullable()
                    ->after('id')
                    ->constrained('study_materials')
                    ->cascadeOnDelete();
                $table->index(['parent_material_id', 'is_active']);
            }
        });

        // YouTube-only lessons do not have a local file; external URLs can exceed 255 chars.
        Schema::table('study_materials', function (Blueprint $table) {
            if (Schema::hasColumn('study_materials', 'file_path')) {
                $table->string('file_path')->nullable()->change();
            }
            if (Schema::hasColumn('study_materials', 'material_url')) {
                $table->text('material_url')->nullable()->change();
            }
        });
    }

    public function down(): void
    {
        Schema::table('study_materials', function (Blueprint $table) {
            if (Schema::hasColumn('study_materials', 'parent_material_id')) {
                $table->dropForeign(['parent_material_id']);
                $table->dropIndex(['parent_material_id', 'is_active']);
                $table->dropColumn('parent_material_id');
            }
            if (Schema::hasColumn('study_materials', 'file_path')) {
                $table->string('file_path')->nullable(false)->change();
            }
            if (Schema::hasColumn('study_materials', 'material_url')) {
                $table->string('material_url')->nullable()->change();
            }
        });
    }
};
