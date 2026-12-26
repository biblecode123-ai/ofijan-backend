<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // TeacherStudent already uses Eloquent SoftDeletes. Ensure the backing
        // table has the nullable timestamp required by that model, including
        // installations created from the original migration.
        if (Schema::hasTable('teacher_students') && ! Schema::hasColumn('teacher_students', 'deleted_at')) {
            Schema::table('teacher_students', function (Blueprint $table) {
                $table->softDeletes();
            });
        }
    }

    public function down(): void
    {
        // Intentionally retain deleted_at on rollback: this migration may
        // encounter databases where the column was added outside migration
        // history, and removing it could make existing SoftDeletes queries fail.
    }
};
