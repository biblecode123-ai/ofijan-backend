<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Migration 000019 owns selected_option_id and answer_text.
        // Keep this migration idempotent for installations where 000019
        // was skipped, but do not remove those columns during this rollback.
        Schema::table('student_answers', function (Blueprint $table) {
            if (! Schema::hasColumn('student_answers', 'selected_option_id')) {
                $table->foreignId('selected_option_id')
                    ->nullable()
                    ->constrained('question_options')
                    ->nullOnDelete();
            }

            if (! Schema::hasColumn('student_answers', 'answer_text')) {
                $table->text('answer_text')->nullable()->after('selected_option');
            }
        });

        Schema::table('exam_attempts', function (Blueprint $table) {
            if (! Schema::hasColumn('exam_attempts', 'status')) {
                $table->enum('status', ['started', 'in_progress', 'completed', 'expired', 'abandoned'])
                    ->default('started')
                    ->after('mode');
            }
            if (! Schema::hasColumn('exam_attempts', 'total_questions')) {
                $table->integer('total_questions')->nullable()->after('status');
            }
            if (! Schema::hasColumn('exam_attempts', 'correct_answers')) {
                $table->integer('correct_answers')->nullable()->after('total_questions');
            }
            if (! Schema::hasColumn('exam_attempts', 'wrong_answers')) {
                $table->integer('wrong_answers')->nullable()->after('correct_answers');
            }
            if (! Schema::hasColumn('exam_attempts', 'skipped_answers')) {
                $table->integer('skipped_answers')->nullable()->after('wrong_answers');
            }
            if (! Schema::hasColumn('exam_attempts', 'time_taken')) {
                $table->integer('time_taken')->nullable()->after('skipped_answers');
            }
        });
    }

    public function down(): void
    {
        // Do not drop student_answers.selected_option_id or answer_text here:
        // they are owned by migration 000019 and may predate this migration.
        Schema::table('exam_attempts', function (Blueprint $table) {
            $columns = [
                'status',
                'total_questions',
                'correct_answers',
                'wrong_answers',
                'skipped_answers',
                'time_taken',
            ];

            $existing = array_values(array_filter(
                $columns,
                fn (string $column) => Schema::hasColumn('exam_attempts', $column)
            ));

            if ($existing !== []) {
                $table->dropColumn($existing);
            }
        });
    }
};
