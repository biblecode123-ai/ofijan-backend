<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasColumn('subscriptions', 'subscription_payment_id')) {
            Schema::table('subscriptions', function (Blueprint $table) {
                // Remove potential duplicate if any
                $table->unique('subscription_payment_id');
            });
        }

        if (Schema::hasColumn('subscription_payments', 'gateway_reference')) {
            Schema::table('subscription_payments', function (Blueprint $table) {
                $table->unique('gateway_reference');
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('subscriptions', 'subscription_payment_id')) {
            Schema::table('subscriptions', function (Blueprint $table) {
                $table->dropUnique(['subscription_payment_id']);
            });
        }

        if (Schema::hasColumn('subscription_payments', 'gateway_reference')) {
            Schema::table('subscription_payments', function (Blueprint $table) {
                $table->dropUnique(['gateway_reference']);
            });
        }
    }
};
