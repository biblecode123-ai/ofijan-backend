<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Altering ENUM in MySQL using database statement since Blueprint enum updating can be problematic
        DB::statement("ALTER TABLE posts MODIFY COLUMN status ENUM('draft', 'published', 'scheduled') DEFAULT 'draft'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back without scheduled if necessary, though it could throw a truncation error if rows exist with 'scheduled'
        DB::statement("ALTER TABLE posts MODIFY COLUMN status ENUM('draft', 'published') DEFAULT 'draft'");
    }
};
