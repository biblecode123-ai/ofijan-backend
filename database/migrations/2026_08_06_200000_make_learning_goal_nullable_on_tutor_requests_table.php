<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The learning goal is optional on the request-a-tutor form —
     * sessions default to physical teaching mode, and a goal is not required.
     */
    public function up(): void
    {
        Schema::table('tutor_requests', function (Blueprint $table) {
            $table->string('learning_goal')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('tutor_requests', function (Blueprint $table) {
            $table->string('learning_goal')->nullable(false)->change();
        });
    }
};
