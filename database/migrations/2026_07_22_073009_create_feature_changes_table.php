<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feature_changes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('feature_id')->constrained('competitor_features')->onDelete('cascade');
            $table->string('change_type');
            $table->text('description');
            $table->date('change_date');
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('feature_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feature_changes');
    }
};
