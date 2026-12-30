<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('questions', 'knowledge_domain')) {
            Schema::table('questions', function (Blueprint $table) {
                $table->string('knowledge_domain', 100)->nullable()->after('domain');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('questions', 'knowledge_domain')) {
            Schema::table('questions', function (Blueprint $table) {
                $table->dropColumn('knowledge_domain');
            });
        }
    }
};
