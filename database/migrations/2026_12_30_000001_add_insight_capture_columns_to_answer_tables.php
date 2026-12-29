<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['student_answers', 'standalone_quiz_answers'] as $table) {
            if (! Schema::hasTable($table)) {
                continue;
            }
            Schema::table($table, function (Blueprint $t) use ($table) {
                if (! Schema::hasColumn($table, 'client_request_id')) {
                    $t->string('client_request_id', 64)->nullable();
                }
                if (! Schema::hasColumn($table, 'is_first_attempt')) {
                    $t->boolean('is_first_attempt')->nullable();
                }
                if (! Schema::hasColumn($table, 'answer_order')) {
                    $t->unsignedSmallInteger('answer_order')->nullable();
                }
                if (! Schema::hasColumn($table, 'bloom_level')) {
                    $t->string('bloom_level', 32)->nullable();
                }
                if (! Schema::hasColumn($table, 'difficulty_at_attempt')) {
                    $t->string('difficulty_at_attempt', 16)->nullable();
                }
            });
        }

        // Unique constraint on client_request_id (idempotency) per table.
        // Use try/catch instead of information_schema so this runs on SQLite too.
        foreach (['student_answers', 'standalone_quiz_answers'] as $table) {
            if (! Schema::hasTable($table) || ! Schema::hasColumn($table, 'client_request_id')) {
                continue;
            }
            $indexName = $table . '_client_request_id_unique';
            try {
                Schema::table($table, function (Blueprint $t) use ($indexName) {
                    $t->unique('client_request_id', $indexName);
                });
            } catch (\Throwable $e) {
                // Index already exists (or unsupported); skip.
            }
        }
    }

    public function down(): void
    {
        foreach (['student_answers', 'standalone_quiz_answers'] as $table) {
            if (! Schema::hasTable($table)) {
                continue;
            }
            $indexName = $table . '_client_request_id_unique';
            try {
                Schema::table($table, function (Blueprint $t) use ($indexName) {
                    $t->dropUnique($indexName);
                });
            } catch (\Throwable $e) {
                // ignore if index missing
            }
            $columns = array_values(array_filter(
                ['client_request_id', 'is_first_attempt', 'answer_order', 'bloom_level', 'difficulty_at_attempt'],
                fn ($c) => Schema::hasColumn($table, $c)
            ));
            if ($columns !== []) {
                Schema::table($table, function (Blueprint $t) use ($columns) {
                    $t->dropColumn($columns);
                });
            }
        }
    }
};
