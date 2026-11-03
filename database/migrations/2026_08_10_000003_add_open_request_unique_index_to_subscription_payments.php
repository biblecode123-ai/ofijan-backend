<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Partial unique index on subscription_payments (user_id, plan_id) for OPEN
 * statuses (pending / re_upload_requested).
 *
 * This is the DB-level backstop for the concurrent submit-proof race: even if
 * two parallel requests both pass the application's row-lock, the database
 * rejects the second insert, so a student can never have two open payment
 * requests for the same plan. Approved/rejected rows are NOT constrained, so
 * renewals keep working.
 *
 * MySQL/MariaDB have no native partial indexes, so the open state is emulated
 * with a generated column that is user_id for open rows and NULL for closed
 * rows (unique indexes ignore NULLs). SQLite/PostgreSQL use a native partial
 * index instead.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('subscription_payments')) {
            return;
        }

        // 1) Close any duplicate open requests that the pre-index race may have
        //    already created, keeping only the most recent one per (user, plan),
        //    so the unique index can be created on existing data.
        $duplicates = DB::table('subscription_payments')
            ->select('user_id', 'plan_id')
            ->whereIn('status', ['pending', 're_upload_requested'])
            ->groupBy('user_id', 'plan_id')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        foreach ($duplicates as $dup) {
            $keepId = DB::table('subscription_payments')
                ->where('user_id', $dup->user_id)
                ->where('plan_id', $dup->plan_id)
                ->whereIn('status', ['pending', 're_upload_requested'])
                ->max('id');

            DB::table('subscription_payments')
                ->where('user_id', $dup->user_id)
                ->where('plan_id', $dup->plan_id)
                ->whereIn('status', ['pending', 're_upload_requested'])
                ->where('id', '!=', $keepId)
                ->update([
                    'status'     => 'rejected',
                    'admin_note' => 'Auto-closed: duplicate open request superseded by migration.',
                ]);
        }

        // 2) Create the partial unique index (driver-aware).
        $driver = DB::connection()->getDriverName();

        if (in_array($driver, ['sqlite', 'pgsql'], true)) {
            DB::statement(
                'CREATE UNIQUE INDEX subscription_payments_open_request_unique '
                . 'ON subscription_payments (user_id, plan_id) '
                . "WHERE status IN ('pending', 're_upload_requested')"
            );

            return;
        }

        // MySQL / MariaDB: use a generated marker based only on status.
        // Do not derive this column from user_id: that column has an ON DELETE
        // CASCADE foreign key, which conflicts with MySQL's generated-column
        // foreign-key restrictions when the generated column is indexed.
        Schema::table('subscription_payments', function (Blueprint $table) {
            $table->unsignedTinyInteger('open_request_status')
                ->nullable()
                ->storedAs("CASE WHEN status IN ('pending','re_upload_requested') THEN 1 ELSE NULL END");
        });

        DB::statement(
            'ALTER TABLE subscription_payments '
            . 'ADD UNIQUE INDEX subscription_payments_open_request_unique (user_id, plan_id, open_request_status)'
        );
    }

    public function down(): void
    {
        if (!Schema::hasTable('subscription_payments')) {
            return;
        }

        $driver = DB::connection()->getDriverName();

        if (in_array($driver, ['sqlite', 'pgsql'], true)) {
            DB::statement('DROP INDEX IF EXISTS subscription_payments_open_request_unique');

            return;
        }

        $index = DB::selectOne(
            'SELECT COUNT(*) AS aggregate FROM information_schema.statistics '
            . 'WHERE table_schema = DATABASE() '
            . 'AND table_name = ? AND index_name = ?',
            ['subscription_payments', 'subscription_payments_open_request_unique']
        );

        if ((int) ($index->aggregate ?? 0) > 0) {
            DB::statement('ALTER TABLE subscription_payments DROP INDEX subscription_payments_open_request_unique');
        }

        foreach (['open_request_status', 'open_request_user_id'] as $column) {
            if (Schema::hasColumn('subscription_payments', $column)) {
                Schema::table('subscription_payments', function (Blueprint $table) use ($column) {
                    $table->dropColumn($column);
                });
            }
        }
    }
};
