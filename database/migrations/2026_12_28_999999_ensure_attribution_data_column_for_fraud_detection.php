<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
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
        // Intentionally retain this compatibility column on rollback.
    }
};
