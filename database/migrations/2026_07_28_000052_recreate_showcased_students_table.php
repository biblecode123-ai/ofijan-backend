<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * The original migration (2026_06_03_000052) exists in the migrations table
     * but the actual table is missing from the database — this recreation fixes that.
     */
    public function up()
    {
        if (Schema::hasTable('showcased_students')) {
            return;
        }

        Schema::create('showcased_students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->enum('profile_type', ['competition', 'top-achiever']);
            $table->foreignId('tutor_profile_id')->nullable()->constrained('tutor_profiles')->nullOnDelete();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active')->index();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('showcased_students');
    }
};
