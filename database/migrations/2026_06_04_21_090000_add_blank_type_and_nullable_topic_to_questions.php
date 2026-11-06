<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (config('database.default') !== 'sqlite') {
            // 1. Add 'blank' to the question_type enum
            DB::statement("ALTER TABLE questions MODIFY COLUMN question_type ENUM('multiple_choice','true_false','matching','essay','blank') NOT NULL");

            // 2. Make topic_id nullable at the DB level
            DB::statement("ALTER TABLE questions MODIFY COLUMN topic_id BIGINT UNSIGNED NULL");
        }
    }

    public function down(): void
    {
        if (config('database.default') !== 'sqlite') {
            DB::statement("ALTER TABLE questions MODIFY COLUMN question_type ENUM('multiple_choice','true_false','matching','essay') NOT NULL");
            DB::statement("ALTER TABLE questions MODIFY COLUMN topic_id BIGINT UNSIGNED NOT NULL");
        }
    }
};
