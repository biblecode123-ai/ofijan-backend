<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\DB;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('subscription_payments')
            && ! Schema::hasColumn('subscription_payments', 'plan_duration_days')) {
            Schema::table('subscription_payments', function (Blueprint $table) {
                $table->unsignedInteger('plan_duration_days')->nullable()->after('plan_price');
            });
        }

        if (Schema::hasTable('approved_payments')
            && Schema::hasColumn('approved_payments', 'payment_request_id')) {
            $duplicates = DB::table('approved_payments')
                ->select('payment_request_id')
                ->whereNotNull('payment_request_id')
                ->groupBy('payment_request_id')
                ->havingRaw('COUNT(*) > 1')
                ->exists();

            if ($duplicates) {
                throw new RuntimeException(
                    'Cannot add the approved-payment uniqueness constraint: duplicate payment_request_id records exist. Reconcile the financial ledger before retrying this migration.'
                );
            }

            Schema::table('approved_payments', function (Blueprint $table) {
                $table->unique('payment_request_id', 'approved_payments_payment_request_id_unique');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('approved_payments')
            && Schema::hasColumn('approved_payments', 'payment_request_id')) {
            Schema::table('approved_payments', function (Blueprint $table) {
                $table->dropUnique('approved_payments_payment_request_id_unique');
            });
        }

        if (Schema::hasTable('subscription_payments')
            && Schema::hasColumn('subscription_payments', 'plan_duration_days')) {
            Schema::table('subscription_payments', function (Blueprint $table) {
                $table->dropColumn('plan_duration_days');
            });
        }
    }
};
