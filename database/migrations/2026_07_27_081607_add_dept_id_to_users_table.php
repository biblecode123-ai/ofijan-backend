<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * - Adds dept_id foreign key column to users table
     * - Migrates existing department string data to dept_id FK
     * - Keeps department column for backward compatibility
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('dept_id')->nullable()->after('department');
            $table->foreign('dept_id')
                  ->references('id')
                  ->on('departments')
                  ->onDelete('set null');
        });

        // Migrate existing department string data to dept_id FK
        // Match by department name first, then by abbreviation
        DB::statement('UPDATE users u
            JOIN departments d ON u.department = d.name
            SET u.dept_id = d.id
            WHERE u.department IS NOT NULL AND u.department != \'\'');

        DB::statement('UPDATE users u
            JOIN departments d ON u.department = d.abbreviation
            SET u.dept_id = d.id
            WHERE u.dept_id IS NULL AND u.department IS NOT NULL AND u.department != \'\'');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['dept_id']);
            $table->dropColumn('dept_id');
        });
    }
};
