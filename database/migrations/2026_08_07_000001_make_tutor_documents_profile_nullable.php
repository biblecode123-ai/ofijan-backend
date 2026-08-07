<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tutor_documents', function (Blueprint $table) {
            // doctrine/dbal-based ->change() silently drops the FK, so we
            // explicitly re-create it as nullOnDelete to keep integrity.
            $table->dropForeign(['tutor_profile_id']);
            $table->foreignId('tutor_profile_id')->nullable()->change();
            $table->foreign('tutor_profile_id')
                ->references('id')
                ->on('tutor_profiles')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('tutor_documents', function (Blueprint $table) {
            $table->dropForeign(['tutor_profile_id']);
            $table->foreignId('tutor_profile_id')->nullable(false)->change();
            $table->foreign('tutor_profile_id')
                ->references('id')
                ->on('tutor_profiles')
                ->cascadeOnDelete();
        });
    }
};
