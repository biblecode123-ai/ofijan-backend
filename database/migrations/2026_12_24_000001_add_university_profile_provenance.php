<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('universities', function (Blueprint $table) {
            if (!Schema::hasColumn('universities', 'profile_sources')) {
                $table->json('profile_sources')->nullable();
            }

            if (!Schema::hasColumn('universities', 'profile_verified_at')) {
                $table->timestamp('profile_verified_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('universities', function (Blueprint $table) {
            $columns = [];
            if (Schema::hasColumn('universities', 'profile_sources')) {
                $columns[] = 'profile_sources';
            }
            if (Schema::hasColumn('universities', 'profile_verified_at')) {
                $columns[] = 'profile_verified_at';
            }
            if ($columns) {
                $table->dropColumn($columns);
            }
        });
    }
};
