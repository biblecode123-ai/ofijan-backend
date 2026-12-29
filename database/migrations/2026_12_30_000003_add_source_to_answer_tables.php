<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['student_answers', 'standalone_quiz_answers'] as $table) {
            if (! Schema::hasTable($table)) continue;
            if (Schema::hasColumn($table, 'source')) continue;
            Schema::table($table, function (Blueprint $t) {
                $t->string('source', 32)->default('web')->nullable()->after('is_first_attempt');
            });
        }
    }

    public function down(): void
    {
        foreach (['student_answers', 'standalone_quiz_answers'] as $table) {
            if (! Schema::hasTable($table)) continue;
            if (! Schema::hasColumn($table, 'source')) continue;
            Schema::table($table, function (Blueprint $t) {
                $t->dropColumn('source');
            });
        }
    }
};
