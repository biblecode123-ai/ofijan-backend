<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('universities', function (Blueprint $table) {
            $table->string('name_am')->nullable()->change();
            $table->enum('institution_type', ['Public', 'Private'])->nullable()->change();
            $table->integer('distance_from_aa_km')->nullable()->change();
            $table->text('weather_description')->nullable()->change();
            $table->text('cafe_quality_info')->nullable()->change();
            $table->text('utilities_status')->nullable()->change();
            $table->enum('cost_of_living_index', ['Low', 'Medium', 'High'])->nullable()->change();
            $table->text('restroom_condition')->nullable()->change();
            $table->integer('generation')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('universities', function (Blueprint $table) {
            $table->string('name_am')->nullable(false)->change();
            $table->enum('institution_type', ['Public', 'Private'])->nullable(false)->change();
            $table->integer('distance_from_aa_km')->nullable(false)->change();
            $table->text('weather_description')->nullable(false)->change();
            $table->text('cafe_quality_info')->nullable(false)->change();
            $table->text('utilities_status')->nullable(false)->change();
            $table->enum('cost_of_living_index', ['Low', 'Medium', 'High'])->nullable(false)->change();
            $table->text('restroom_condition')->nullable(false)->change();
            $table->integer('generation')->nullable(false)->change();
        });
    }
};
