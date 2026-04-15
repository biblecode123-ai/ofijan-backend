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
        Schema::create('template_downloads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->onDelete('cascade');
            $table->foreignId('template_id')
                ->constrained('templates')
                ->onDelete('cascade');
            $table->timestamp('downloaded_at');
            $table->timestamps();

            // Unique constraint: one download record per user per template
            $table->unique(['user_id', 'template_id'], 'unique_user_template_download');

            // Indexes for performance
            $table->index('user_id', 'idx_downloads_user');
            $table->index('template_id', 'idx_downloads_template');
            $table->index('downloaded_at', 'idx_downloads_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('template_downloads');
    }
};
