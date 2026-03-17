<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('scholarship_types', function (Blueprint $table) {
            $table->string('type_name')->nullable()->after('name');
            $table->text('description')->nullable()->after('type_name');
            $table->string('icon', 50)->nullable()->after('description');
            $table->string('color', 20)->nullable()->after('icon');
            $table->boolean('is_active')->default(true)->after('color');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('scholarship_types', function (Blueprint $table) {
            $table->dropColumn(['description', 'icon', 'color', 'is_active']);
        });
    }
};
