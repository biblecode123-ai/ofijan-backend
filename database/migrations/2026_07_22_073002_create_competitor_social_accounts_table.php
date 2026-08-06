<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('competitor_social_accounts')) {
            Schema::create('competitor_social_accounts', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->foreignUuid('competitor_id')->constrained()->cascadeOnDelete();
                $table->foreignUuid('channel_id')->constrained('digital_channels')->cascadeOnDelete();
                $table->string('username');
                $table->string('account_name');
                $table->string('url', 500);
                $table->bigInteger('followers')->default(0);
                $table->bigInteger('following')->default(0);
                $table->boolean('verified')->default(false);
                $table->timestamp('last_checked')->nullable();
                $table->enum('status', ['ACTIVE', 'INACTIVE', 'UNKNOWN'])->default('ACTIVE');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('competitor_social_accounts');
    }
};
