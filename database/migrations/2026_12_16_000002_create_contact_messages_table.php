<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Messages sent from the public "Contact us" form (POST /api/v1/contact).
 *
 * Only creates a new table; nothing existing is changed.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('contact_messages')) {
            return;
        }

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('email', 190);
            $table->string('subject', 150)->nullable();
            $table->text('message');
            // Set when the sender was signed in. No foreign key, so deleting a
            // user never deletes or blocks their old support messages.
            $table->unsignedBigInteger('user_id')->nullable()->index();
            // HMAC of the sender IP (keyed with APP_KEY), never the raw IP.
            $table->string('ip_hash', 64)->nullable();
            $table->string('user_agent', 255)->nullable();
            $table->string('status', 20)->default('new')->index();
            $table->timestamp('handled_at')->nullable();
            $table->timestamps();

            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_messages');
    }
};
