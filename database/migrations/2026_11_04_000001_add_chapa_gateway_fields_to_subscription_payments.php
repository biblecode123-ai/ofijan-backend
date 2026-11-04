<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('subscription_payments')) {
            Schema::table('subscription_payments', function (Blueprint $table) {
                if (!Schema::hasColumn('subscription_payments', 'gateway_reference')) {
                    $table->string('gateway_reference', 100)->nullable()->unique();
                }
                if (!Schema::hasColumn('subscription_payments', 'gateway_checkout_url')) {
                    $table->text('gateway_checkout_url')->nullable();
                }
            });
        }

        if (Schema::hasTable('approved_payments') && Schema::hasColumn('approved_payments', 'approved_by')) {
            Schema::table('approved_payments', function (Blueprint $table) {
                $table->unsignedBigInteger('approved_by')->nullable()->change();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('approved_payments') && Schema::hasColumn('approved_payments', 'approved_by')) {
            Schema::table('approved_payments', function (Blueprint $table) {
                $table->unsignedBigInteger('approved_by')->nullable(false)->change();
            });
        }

        if (Schema::hasTable('subscription_payments')) {
            Schema::table('subscription_payments', function (Blueprint $table) {
                if (Schema::hasColumn('subscription_payments', 'gateway_reference')) {
                    $table->dropUnique(['gateway_reference']);
                    $table->dropColumn('gateway_reference');
                }
                if (Schema::hasColumn('subscription_payments', 'gateway_checkout_url')) {
                    $table->dropColumn('gateway_checkout_url');
                }
            });
        }
    }
};
