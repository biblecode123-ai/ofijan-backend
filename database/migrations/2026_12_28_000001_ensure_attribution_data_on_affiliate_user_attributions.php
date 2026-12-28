<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ensure legacy databases have the JSON payload used by affiliate
     * duplicate-IP fraud detection. Safe when the original create migration
     * has already added the column.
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
        // Intentionally retain the column: older application versions may
        // already be writing attribution metadata into it.
    }
};
