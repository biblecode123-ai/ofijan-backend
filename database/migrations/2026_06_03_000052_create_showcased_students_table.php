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
        if (\DB::getDriverName() === 'mysql') \DB::statement('SET FOREIGN_KEY_CHECKS=0');
        Schema::dropIfExists('showcased_students');
        if (\DB::getDriverName() === 'mysql') \DB::statement('SET FOREIGN_KEY_CHECKS=1');

        Schema::create('showcased_students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->enum('profile_type', ['competition', 'top-achiever']);
            $table->foreignId('tutor_profile_id')->nullable()->constrained('tutor_profiles')->nullOnDelete();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('showcased_students');
    }
};
