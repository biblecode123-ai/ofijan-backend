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
        Schema::create('tutor_grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tutor_profile_id')->constrained('tutor_profiles')->cascadeOnDelete();
            $table->tinyInteger('grade_level'); // 6-12
            $table->decimal('hourly_rate', 10, 2)->nullable();
            $table->boolean('is_negotiable')->default(false);
            $table->timestamps();

            $table->unique(['tutor_profile_id', 'grade_level']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tutor_grades');
    }
};
