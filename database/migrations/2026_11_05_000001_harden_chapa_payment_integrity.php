<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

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

        // Automated Chapa approvals have no human approver. The original
        // approved_payments migration made approved_by NOT NULL with CASCADE,
        // which makes every server-verified payment fail at ledger insertion.
        // Preserve the actor as nullable and retain the ledger if an admin is deleted.
        if (Schema::hasTable('approved_payments')
            && Schema::hasColumn('approved_payments', 'approved_by')) {
            Schema::table('approved_payments', function (Blueprint $table) {
                $table->dropForeign('approved_payments_approved_by_foreign');
                $table->unsignedBigInteger('approved_by')->nullable()->change();
                $table->foreign('approved_by')
                    ->references('id')->on('users')
                    ->nullOnDelete();
            });
        }

        if (Schema::hasTable('approved_payments')) {
            Schema::table('approved_payments', function (Blueprint $table) {
                if (! Schema::hasColumn('approved_payments', 'status')) {
                    $table->string('status', 30)->default('approved')->after('plan_price');
                }
                if (! Schema::hasColumn('approved_payments', 'reversed_at')) {
                    $table->timestamp('reversed_at')->nullable()->after('status');
                }
                if (! Schema::hasColumn('approved_payments', 'reversal_reason')) {
                    $table->string('reversal_reason', 255)->nullable()->after('reversed_at');
                }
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

        if (Schema::hasTable('approved_payments')) {
            Schema::table('approved_payments', function (Blueprint $table) {
                foreach (['reversal_reason', 'reversed_at', 'status'] as $column) {
                    if (Schema::hasColumn('approved_payments', $column)) {
                        $table->dropColumn($column);
                    }
                }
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
