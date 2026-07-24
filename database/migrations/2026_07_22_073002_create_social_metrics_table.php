<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('social_metrics', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('competitor_id')->constrained('competitors')->onDelete('cascade');
            $table->string('platform');
            $table->bigInteger('followers_count')->default(0);
            $table->decimal('engagement_rate', 5, 2)->default(0);
            $table->timestamp('recorded_at');
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['competitor_id', 'platform']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('social_metrics');
    }
};
