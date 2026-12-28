<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_answers', function (Blueprint $table) {
            $table->boolean('is_correct')->nullable()->default(false)->change();
        });

        // New essay submissions can now persist null as "not yet graded".
        // Historical rows are deliberately left untouched because some may
        // have been manually graded and cannot safely be inferred here.
    }

    public function down(): void
    {
        // A rollback cannot preserve the ungraded state in a NOT NULL column.
        Schema::table('student_answers', function (Blueprint $table) {
            $table->boolean('is_correct')->default(false)->nullable(false)->change();
        });
    }
};
