<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('study_materials', function (Blueprint $table) {
            $table->foreignId('parent_material_id')->nullable()->constrained('study_materials')->onDelete('cascade');
            $table->longText('material_url')->nullable();
        });
    }

    public function down()
    {
        Schema::table('study_materials', function (Blueprint $table) {
            $table->dropForeign(['parent_material_id']);
            $table->dropColumn(['parent_material_id', 'material_url']);
        });
    }
};
