<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('autosave_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('autosave_settings', 'local_essay_debounce_seconds')) {
                $table->unsignedInteger('local_essay_debounce_seconds')->default(3)->after('min_sync_interval_seconds');
            }
            if (!Schema::hasColumn('autosave_settings', 'offline_recovery_enabled')) {
                $table->boolean('offline_recovery_enabled')->default(true)->after('local_essay_debounce_seconds');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('autosave_settings', function (Blueprint $table) {
            $table->dropColumn(['local_essay_debounce_seconds', 'offline_recovery_enabled']);
        });
    }
};
