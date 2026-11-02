<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('subscriptions') && !Schema::hasColumn('subscriptions', 'department_id')) {
            Schema::table('subscriptions', function (Blueprint $table) {
                $table->foreignId('department_id')->nullable()->after('plan_id')->constrained('departments')->nullOnDelete();
            });

            // Backfill existing subscriptions with user's department_id
            if (Schema::hasColumn('users', 'department_id')) {
                DB::statement("
                    UPDATE subscriptions s
                    INNER JOIN users u ON s.user_id = u.id
                    SET s.department_id = u.department_id
                    WHERE s.department_id IS NULL AND u.department_id IS NOT NULL
                ");
            }
        }

        if (Schema::hasTable('subscription_payments') && !Schema::hasColumn('subscription_payments', 'department_id')) {
            Schema::table('subscription_payments', function (Blueprint $table) {
                $table->foreignId('department_id')->nullable()->after('plan_id')->constrained('departments')->nullOnDelete();
            });

            // Backfill existing subscription payments with user's department_id
            if (Schema::hasColumn('users', 'department_id')) {
                DB::statement("
                    UPDATE subscription_payments sp
                    INNER JOIN users u ON sp.user_id = u.id
                    SET sp.department_id = u.department_id
                    WHERE sp.department_id IS NULL AND u.department_id IS NOT NULL
                ");
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('subscriptions') && Schema::hasColumn('subscriptions', 'department_id')) {
            Schema::table('subscriptions', function (Blueprint $table) {
                $table->dropForeign(['department_id']);
                $table->dropColumn('department_id');
            });
        }

        if (Schema::hasTable('subscription_payments') && Schema::hasColumn('subscription_payments', 'department_id')) {
            Schema::table('subscription_payments', function (Blueprint $table) {
                $table->dropForeign(['department_id']);
                $table->dropColumn('department_id');
            });
        }
    }
};
