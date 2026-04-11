<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add 'document' to the media_type enum to support existing data
        Schema::table('post_media', function (Blueprint $table) {
            $table->enum('media_type', ['image', 'video', 'file', 'document'])->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('post_media', function (Blueprint $table) {
            $table->enum('media_type', ['image', 'video', 'file'])->change();
        });
    }
};
