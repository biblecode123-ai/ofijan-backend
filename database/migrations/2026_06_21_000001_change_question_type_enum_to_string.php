<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            $table->string('question_type', 50)->change();
        });
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE questions MODIFY COLUMN question_type ENUM('mcq', 'multiple_choice', 'true_false', 'short_answer', 'essay', 'matching') NOT NULL");
    }
};
