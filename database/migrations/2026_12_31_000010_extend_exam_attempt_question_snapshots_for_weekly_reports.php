<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('exam_attempt_question_snapshots', function (Blueprint $table) {
            if (!Schema::hasColumn('exam_attempt_question_snapshots', 'content_snapshot')) {
                $table->longText('content_snapshot')->nullable();
            }
            if (!Schema::hasColumn('exam_attempt_question_snapshots', 'shown_at')) {
                $table->timestamp('shown_at')->nullable()->index();
            }
            if (!Schema::hasColumn('exam_attempt_question_snapshots', 'time_spent_seconds')) {
                $table->unsignedInteger('time_spent_seconds')->default(0);
            }
            if (!Schema::hasColumn('exam_attempt_question_snapshots', 'time_tracking_updated_at')) {
                $table->timestamp('time_tracking_updated_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('exam_attempt_question_snapshots', function (Blueprint $table) {
            foreach (['content_snapshot', 'shown_at', 'time_spent_seconds', 'time_tracking_updated_at'] as $column) {
                if (Schema::hasColumn('exam_attempt_question_snapshots', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
