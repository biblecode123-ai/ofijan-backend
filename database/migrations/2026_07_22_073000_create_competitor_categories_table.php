<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('competitor_categories', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->uuid('parent_id')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::table('competitor_categories', function (Blueprint $table) {
            $table->foreign('parent_id')->references('id')->on('competitor_categories')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('competitor_categories');
    }
};
