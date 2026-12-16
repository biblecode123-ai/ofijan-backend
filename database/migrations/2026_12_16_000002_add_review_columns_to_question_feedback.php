<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Lets admins work through the question reports students send from exams
 * ("wrong answer", "typo", ...): each report is pending until an admin marks it
 * resolved, with an optional note.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('question_feedback')) {
            return;
        }

        Schema::table('question_feedback', function (Blueprint $table) {
            if (! Schema::hasColumn('question_feedback', 'status')) {
                $table->string('status', 20)->default('pending')->after('comment');
                $table->index('status');
            }
            if (! Schema::hasColumn('question_feedback', 'admin_notes')) {
                $table->text('admin_notes')->nullable()->after('status');
            }
            if (! Schema::hasColumn('question_feedback', 'resolved_at')) {
                $table->timestamp('resolved_at')->nullable()->after('admin_notes');
            }
            if (! Schema::hasColumn('question_feedback', 'resolved_by')) {
                $table->unsignedBigInteger('resolved_by')->nullable()->after('resolved_at');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('question_feedback')) {
            return;
        }

        Schema::table('question_feedback', function (Blueprint $table) {
            if (Schema::hasColumn('question_feedback', 'status')) {
                $table->dropIndex(['status']);
            }
            foreach (['status', 'admin_notes', 'resolved_at', 'resolved_by'] as $column) {
                if (Schema::hasColumn('question_feedback', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
