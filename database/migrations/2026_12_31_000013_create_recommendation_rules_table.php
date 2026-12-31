<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recommendation_rules', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('metric', 80);
            $table->string('operator', 12);
            $table->decimal('threshold', 12, 4);
            $table->unsignedInteger('minimum_questions')->default(5);
            $table->json('message_templates');
            $table->string('action_type', 32);
            $table->unsignedInteger('priority')->default(100);
            $table->boolean('active')->default(true)->index();
            $table->timestamps();
            $table->index(['active', 'priority']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recommendation_rules');
    }
};
