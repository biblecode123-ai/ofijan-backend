<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('student_weekly_reports')) {
            return;
        }

        Schema::table('student_weekly_reports', function (Blueprint $table) {
            if (! Schema::hasColumn('student_weekly_reports', 'telegram_delivered_at')) {
                $table->timestamp('telegram_delivered_at')->nullable()->after('generated_at');
            }
            if (! Schema::hasColumn('student_weekly_reports', 'delivery_channel')) {
                $table->string('delivery_channel', 32)->nullable()->after('telegram_delivered_at');
            }
            if (! Schema::hasColumn('student_weekly_reports', 'delivery_status')) {
                $table->string('delivery_status', 32)->nullable()->after('delivery_channel');
            }
            if (! Schema::hasColumn('student_weekly_reports', 'delivery_error')) {
                $table->text('delivery_error')->nullable()->after('delivery_status');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('student_weekly_reports')) {
            return;
        }
        foreach (['telegram_delivered_at', 'delivery_channel', 'delivery_status', 'delivery_error'] as $col) {
            if (! Schema::hasColumn('student_weekly_reports', $col)) {
                continue;
            }
            Schema::table('student_weekly_reports', function (Blueprint $table) use ($col) {
                $table->dropColumn($col);
            });
        }
    }
};
