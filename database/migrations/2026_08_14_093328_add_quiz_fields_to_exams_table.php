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
        Schema::table('exams', function (Blueprint $table) {
            // Quiz-specific availability period
            $table->dateTime('active_from')->nullable()->after('is_premium');
            $table->dateTime('active_until')->nullable()->after('active_from');
            
            // Optional League relationship for Quiz
            $table->foreignId('league_id')->nullable()->after('active_until')->constrained('leagues')->nullOnDelete();
            
            // Add indexes for performance
            $table->index(['active_from', 'active_until'], 'idx_quiz_availability');
            $table->index('league_id', 'idx_quiz_league');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('exams', function (Blueprint $table) {
            $table->dropForeign(['league_id']);
            $table->dropIndex(['active_from', 'active_until']);
            $table->dropIndex('league_id');
            $table->dropColumn(['active_from', 'active_until', 'league_id']);
        });
    }
};
