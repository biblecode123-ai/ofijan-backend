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
        // Add 'document' to the media_type enum using raw SQL
        // Doctrine DBAL doesn't support MySQL ENUM type, so we use raw SQL
        DB::statement("ALTER TABLE post_media MODIFY COLUMN media_type ENUM('image', 'video', 'file', 'document') NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove 'document' from the media_type enum using raw SQL
        DB::statement("ALTER TABLE post_media MODIFY COLUMN media_type ENUM('image', 'video', 'file') NOT NULL");
    }
};
