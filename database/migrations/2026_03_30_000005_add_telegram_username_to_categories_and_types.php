<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('blog_categories', function (Blueprint $table) {
            $table->string('telegram_channel_username')->nullable()->after('telegram_channel_id');
        });

        Schema::table('scholarship_types', function (Blueprint $table) {
            $table->string('telegram_channel_username')->nullable()->after('telegram_channel_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('blog_categories', function (Blueprint $table) {
            $table->dropColumn('telegram_channel_username');
        });

        Schema::table('scholarship_types', function (Blueprint $table) {
            $table->dropColumn('telegram_channel_username');
        });
    }
};
