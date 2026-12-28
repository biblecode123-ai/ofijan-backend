<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Repair schema drift on installations where the original exam_attempts
 * migration ran before the status column was added to the canonical schema.
 *
 * The status column is distinct from attempt_status: status tracks the
 * grading lifecycle (started/processing/completed/failed), while
 * attempt_status tracks the active/completed attempt state used by legacy
 * quiz flows.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('exam_attempts') || Schema::hasColumn('exam_attempts', 'status')) {
            return;
        }

        Schema::table('exam_attempts', function (Blueprint $table) {
            $table->string('status')->default('started')->after('end_time');
        });
    }

    public function down(): void
    {
        // Keep lifecycle state data on rollback. This migration is a
        // compatibility repair and cannot safely infer whether the column
        // existed before the migration on every deployed environment.
    }
};
