<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('intelligence_alerts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->text('message');
            $table->string('severity'); // e.g., low, medium, high
            $table->boolean('is_read')->default(false);
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('severity');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('intelligence_alerts');
    }
};
