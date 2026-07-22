<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('app_reviews', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('app_id')->constrained('competitor_apps')->onDelete('cascade');
            $table->integer('rating');
            $table->text('comment')->nullable();
            $table->string('reviewer_name')->nullable();
            $table->date('review_date');
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('app_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('app_reviews');
    }
};
