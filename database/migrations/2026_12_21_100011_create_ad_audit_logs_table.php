<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Sponsorship ads: who changed what (approvals, payments, status changes).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('ad_audit_logs')) {
            return;
        }

        Schema::create('ad_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->string('action', 64);
            $table->string('entity_type', 32); // advertiser|agreement|payment|campaign|creative|placement|legacy_ad
            $table->unsignedBigInteger('entity_id');
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->json('changes')->nullable();
            $table->text('reason')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();

            $table->index(['entity_type', 'entity_id']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ad_audit_logs');
    }
};
