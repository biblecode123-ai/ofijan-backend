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
        Schema::create('templates', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->foreignId('category_id')
                ->constrained('template_categories')
                ->onDelete('cascade');
            $table->string('file_path'); // PPT file storage path
            $table->json('preview_images'); // Array of preview image paths
            $table->boolean('is_premium')->default(true);
            $table->unsignedBigInteger('downloads_count')->default(0);
            $table->timestamps();

            // Indexes for performance
            $table->index('category_id', 'idx_templates_category');
            $table->index('is_premium', 'idx_templates_premium');
            $table->index(['category_id', 'is_premium'], 'idx_templates_category_premium');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('templates');
    }
};
