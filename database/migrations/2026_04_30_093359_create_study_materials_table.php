<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Dummy migration to prevent FileNotFoundException during rollback/fresh
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
