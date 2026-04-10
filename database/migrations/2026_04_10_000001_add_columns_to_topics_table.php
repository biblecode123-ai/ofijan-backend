<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('topics', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('category_id');
            $table->string('difficulty')->nullable()->after('is_active');
            $table->string('name')->nullable()->after('difficulty');
        });
    }

    public function down()
    {
        Schema::table('topics', function (Blueprint $table) {
            $table->dropColumn(['is_active', 'difficulty', 'name']);
        });
    }
};