<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Sponsorship ads: the fixed slots the website and Android app render.
 * Rows come from `php artisan ads:seed-placements`.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('ad_placements')) {
            return;
        }

        Schema::create('ad_placements', function (Blueprint $table) {
            $table->id();
            $table->string('placement_key', 64)->unique();
            $table->string('placement_name');
            $table->text('description')->nullable();
            $table->json('supported_channels')->nullable();
            $table->json('supported_formats')->nullable();
            $table->string('aspect_ratio', 20)->nullable();
            $table->unsignedInteger('recommended_width')->nullable();
            $table->unsignedInteger('recommended_height')->nullable();
            $table->unsignedInteger('maximum_creatives')->nullable();
            $table->unsignedInteger('frequency_cap_daily')->nullable();
            $table->unsignedInteger('cooldown_seconds')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('priority')->default(50);
            $table->string('legacy_placement', 20)->nullable();
            $table->timestamps();

            $table->index('is_active');
            $table->index('legacy_placement');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ad_placements');
    }
};
