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
        Schema::table('posts', function (Blueprint $table) {
            if (!Schema::hasColumn('posts', 'shares_count')) {
                $table->integer('shares_count')->default(0)->after('telegram_sent_at');
            }
            if (!Schema::hasColumn('posts', 'share_platforms')) {
                $table->json('share_platforms')->nullable()->after('shares_count'); // Track shares by platform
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
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn(['shares_count', 'share_platforms']);
        });
    }
};
