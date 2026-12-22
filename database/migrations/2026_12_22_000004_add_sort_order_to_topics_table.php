<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('topics', function (Blueprint $table) {
            if (!Schema::hasColumn('topics', 'sort_order')) {
                $table->integer('sort_order')->default(0)->after('order_index');
            }
        });
    }

    public function down()
    {
        Schema::table('topics', function (Blueprint $table) {
            if (Schema::hasColumn('topics', 'sort_order')) {
                $table->dropColumn('sort_order');
            }
        });
    }
};
