<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('subscription_payments')) {
            return;
        }

        $driver = DB::connection()->getDriverName();

        if (! in_array($driver, ['mysql', 'mariadb'], true)) {
            return;
        }

        $index = DB::selectOne(
            'SELECT COUNT(*) AS aggregate FROM information_schema.statistics '
            . 'WHERE table_schema = DATABASE() '
            . 'AND table_name = ? AND index_name = ?',
            ['subscription_payments', 'subscription_payments_open_request_unique']
        );

        if (Schema::hasColumn('subscription_payments', 'open_request_user_id')) {
            if ((int) ($index->aggregate ?? 0) > 0) {
                DB::statement('ALTER TABLE subscription_payments DROP INDEX subscription_payments_open_request_unique');
            }

            Schema::table('subscription_payments', function (Blueprint $table) {
                $table->dropColumn('open_request_user_id');
            });
        }

        if (! Schema::hasColumn('subscription_payments', 'open_request_status')) {
            Schema::table('subscription_payments', function (Blueprint $table) {
                $table->unsignedTinyInteger('open_request_status')
                    ->nullable()
                    ->storedAs("CASE WHEN status IN ('pending','re_upload_requested') THEN 1 ELSE NULL END");
            });
        }

        $index = DB::selectOne(
            'SELECT COUNT(*) AS aggregate FROM information_schema.statistics '
            . 'WHERE table_schema = DATABASE() '
            . 'AND table_name = ? AND index_name = ?',
            ['subscription_payments', 'subscription_payments_open_request_unique']
        );

        if ((int) ($index->aggregate ?? 0) === 0) {
            DB::statement(
                'ALTER TABLE subscription_payments '
                . 'ADD UNIQUE INDEX subscription_payments_open_request_unique (user_id, plan_id, open_request_status)'
            );
        }
    }

    public function down(): void
    {
        // Keep the database-level uniqueness guard in place during rollbacks.
        // The previous generated-column implementation conflicts with the
        // users foreign key's ON DELETE CASCADE behavior on MySQL.
    }
};
