<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('competitors', function (Blueprint $table) {
            $table->string('funding_stage', 100)->nullable()
                ->after('company_size')
                ->comment('e.g. Seed, Series A, Series B, Growth, Public');
            $table->decimal('total_funding', 18, 2)->nullable()
                ->after('funding_stage')
                ->comment('Total funding raised in ETB');
            $table->text('key_investors')->nullable()
                ->after('total_funding')
                ->comment('Comma-separated list of key investors or backers');
        });
    }

    public function down(): void
    {
        Schema::table('competitors', function (Blueprint $table) {
            $table->dropColumn(['funding_stage', 'total_funding', 'key_investors']);
        });
    }
};
