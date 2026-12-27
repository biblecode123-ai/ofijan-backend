<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('standalone_quiz_answers', function (Blueprint $table) {
            if (! Schema::hasColumn('standalone_quiz_answers', 'time_taken_seconds')) {
                $table->unsignedInteger('time_taken_seconds')->nullable();
            }
            if (! Schema::hasColumn('standalone_quiz_answers', 'first_answered_at')) {
                $table->timestamp('first_answered_at')->nullable();
            }
            if (! Schema::hasColumn('standalone_quiz_answers', 'answer_change_count')) {
                $table->unsignedSmallInteger('answer_change_count')->default(0);
            }
        });
    }

    public function down(): void
    {
        Schema::table('standalone_quiz_answers', function (Blueprint $table) {
            $columns = array_values(array_filter(
                ['time_taken_seconds', 'first_answered_at', 'answer_change_count'],
                fn ($column) => Schema::hasColumn('standalone_quiz_answers', $column)
            ));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
