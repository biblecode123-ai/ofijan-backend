<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('competitor_content', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('competitor_id')->constrained('competitors')->onDelete('cascade');
            $table->string('title');
            $table->string('url');
            $table->string('type');
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('competitor_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('competitor_content');
    }
};
