<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration
{
    /**
     * Final compatibility guard for legacy affiliate attribution schemas.
     * Runs after the existing dated migrations so fraud detection can rely
     * on the JSON payload column when scanning attribution records.
     */
    public function up(): void
    {
        if (Schema::hasTable('affiliate_user_attributions')
            && !Schema::hasColumn('affiliate_user_attributions', 'attribution_data')) {
            Schema::table('affiliate_user_attributions', function (Blueprint $table) {
                $table->json('attribution_data')->nullable();
            });
        }
    }

    public function down(): void
    {
        // Keep the column to avoid removing attribution metadata written by
        // application versions that may still be active during a rollback.
    }
};
