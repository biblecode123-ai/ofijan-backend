<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Sponsorship ads: companies that buy ad space. Additive, new table only.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('advertisers')) {
            return;
        }

        Schema::create('advertisers', function (Blueprint $table) {
            $table->id();
            $table->string('company_name');
            $table->string('contact_person')->nullable();
            $table->string('email')->nullable();
            $table->string('phone', 50)->nullable();
            $table->text('address')->nullable();
            $table->string('website_url', 500)->nullable();
            $table->string('logo_path')->nullable();
            $table->string('industry', 100)->nullable();
            $table->string('status', 20)->default('active'); // active|inactive|archived
            $table->text('internal_notes')->nullable();
            $table->boolean('is_legacy')->default(false);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index('status');
            $table->index('company_name');
            $table->index('is_legacy');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('advertisers');
    }
};
