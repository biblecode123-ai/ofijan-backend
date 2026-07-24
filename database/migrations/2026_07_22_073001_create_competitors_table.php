<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('competitors', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('category_id')->nullable()->constrained('competitor_categories')->nullOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('website', 500)->nullable();
            $table->string('logo', 500)->nullable();
            $table->string('country', 100)->default('Ethiopia');
            $table->string('city', 100)->nullable();
            $table->integer('founded_year')->nullable();
            $table->text('target_market')->nullable();
            $table->string('business_model', 255)->nullable();
            $table->string('company_size', 100)->nullable();
            $table->decimal('threat_score', 5, 2)->default(0);
            $table->enum('threat_level', ['LOW', 'MEDIUM', 'HIGH', 'CRITICAL'])->default('LOW');
            $table->boolean('ai_discovered')->default(false);
            $table->decimal('ai_confidence_score', 5, 2)->default(0);
            $table->enum('status', ['ACTIVE', 'INACTIVE', 'UNKNOWN'])->default('ACTIVE');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('competitors');
    }
};
