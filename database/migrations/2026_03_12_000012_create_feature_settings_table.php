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
        // Check if table already exists
        if (! Schema::hasTable('feature_settings')) {
            Schema::create('feature_settings', function (Blueprint $table) {
                $table->id();
                $table->string('feature_name')->unique();
                $table->string('description')->nullable();
                $table->enum('access_type', ['free', 'premium'])->default('premium');
                $table->decimal('price', 10, 2)->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feature_settings');
    }
};
