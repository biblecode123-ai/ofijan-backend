<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropForeign(['curriculum_id']);
            $table->foreignId('curriculum_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->foreignId('curriculum_id')->nullable(false)->change();
            $table->foreign('curriculum_id')->references('id')->on('curricula')->cascadeOnDelete();
        });
    }
};
