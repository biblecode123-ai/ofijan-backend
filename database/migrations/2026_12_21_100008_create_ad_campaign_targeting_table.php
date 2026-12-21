<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Sponsorship ads: targeting rules (audience, department, exam category).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('ad_campaign_targeting')) {
            return;
        }

        Schema::create('ad_campaign_targeting', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->constrained('ad_campaigns')->cascadeOnDelete();
            $table->string('rule_type', 20); // audience|department|category
            $table->string('value', 191);
            $table->string('mode', 10)->default('include'); // include|exclude
            $table->timestamps();

            $table->index(['campaign_id', 'rule_type']);
            $table->index(['rule_type', 'value']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ad_campaign_targeting');
    }
};
