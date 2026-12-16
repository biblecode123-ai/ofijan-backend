<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Saved copies of a department's curriculum (courses, chapters, topics,
 * sub-topics) so admins can list versions, compare two of them and see what
 * changed. A copy is saved automatically around each department import and
 * whenever an admin saves one by hand. Add-only: no existing table changes.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('curriculum_versions')) {
            return;
        }

        Schema::create('curriculum_versions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('department_id');
            $table->unsignedInteger('version_number');
            $table->string('label', 80)->nullable();
            // manual | before_import | import
            $table->string('source', 20)->default('manual');
            $table->string('schema_version', 10)->default('1.0');
            // sha256 of the curriculum part of the snapshot (not the timestamp)
            $table->char('checksum', 64);
            $table->json('counts')->nullable();
            $table->longText('snapshot');
            $table->text('note')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->unique(['department_id', 'version_number'], 'curriculum_versions_dept_number_unique');
            $table->index(['department_id', 'checksum'], 'curriculum_versions_dept_checksum_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('curriculum_versions');
    }
};
