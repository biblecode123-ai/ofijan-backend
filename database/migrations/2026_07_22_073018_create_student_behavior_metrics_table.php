<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_behavior_metrics', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained('users')->onDelete('cascade');
            $table->string('metric_name');
            $table->decimal('value', 15, 2);
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['user_id', 'metric_name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_behavior_metrics');
    }
};
