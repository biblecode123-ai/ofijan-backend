<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add an immutable department snapshot to each Premium entitlement source.
     *
     * Existing rows intentionally remain NULL: their historical department
     * cannot be reconstructed reliably from the user's current profile.
     */
    public function up(): void
    {
        Schema::table('subscription_payments', function (Blueprint $table) {
            if (! Schema::hasColumn('subscription_payments', 'department_id')) {
                $table->foreignId('department_id')
                    ->nullable()
                    ->after('user_id')
                    ->constrained('departments')
                    ->nullOnDelete();
            }
        });

        Schema::table('subscriptions', function (Blueprint $table) {
            if (! Schema::hasColumn('subscriptions', 'department_id')) {
                $table->foreignId('department_id')
                    ->nullable()
                    ->after('user_id')
                    ->constrained('departments')
                    ->nullOnDelete();
            }
        });

        Schema::table('user_rewards', function (Blueprint $table) {
            if (! Schema::hasColumn('user_rewards', 'department_id')) {
                $table->foreignId('department_id')
                    ->nullable()
                    ->after('user_id')
                    ->constrained('departments')
                    ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        foreach (['subscription_payments', 'subscriptions', 'user_rewards'] as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'department_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropConstrainedForeignId('department_id');
                });
            }
        }
    }
};
