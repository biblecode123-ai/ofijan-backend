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

        // Essay responses are not automatically graded by this endpoint.
        // Earlier MySQL configurations may have coerced their null result to
        // false, so restore the explicit "ungraded" state for essay rows.
        DB::table('student_answers')
            ->whereIn('question_id', function ($query) {
                $query->select('id')
                    ->from('questions')
                    ->where('question_type', 'essay');
            })
            ->update(['is_correct' => null]);
    }

    public function down(): void
    {
        // A rollback cannot preserve the ungraded state in a NOT NULL column.
        DB::table('student_answers')
            ->whereNull('is_correct')
            ->update(['is_correct' => false]);

        Schema::table('student_answers', function (Blueprint $table) {
            $table->boolean('is_correct')->default(false)->nullable(false)->change();
        });
    }
};
