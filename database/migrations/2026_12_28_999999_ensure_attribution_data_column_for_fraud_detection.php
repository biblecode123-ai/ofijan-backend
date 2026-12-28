<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('affiliate_user_attributions')) {
            return;
        }

        // Query MySQL metadata directly. This avoids relying on cached schema
        // listings when a test database has been rebuilt or partially migrated.
        $column = DB::selectOne(
            'SELECT COUNT(*) AS aggregate
             FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE()
               AND TABLE_NAME = ?
               AND COLUMN_NAME = ?',
            ['affiliate_user_attributions', 'attribution_data']
        );

        if ((int) ($column->aggregate ?? 0) === 0) {
            DB::statement(
                'ALTER TABLE affiliate_user_attributions
                 ADD COLUMN attribution_data JSON NULL'
            );
        }
    }

    public function down(): void
    {
        // Keep the compatibility column to protect existing attribution metadata.
    }
};
