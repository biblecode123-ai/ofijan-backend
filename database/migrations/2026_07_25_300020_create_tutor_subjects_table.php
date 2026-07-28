<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tutor_subjects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tutor_profile_id')->constrained()->cascadeOnDelete();
            $table->string('subject_name');
            $table->json('grade_levels')->nullable(); // ["6","7","8","9","10","11","12"]
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['tutor_profile_id', 'subject_name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tutor_subjects');
    }
};
