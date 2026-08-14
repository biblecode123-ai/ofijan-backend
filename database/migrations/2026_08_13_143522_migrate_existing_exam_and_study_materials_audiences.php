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
        // Migrate existing exams
        \Illuminate\Support\Facades\DB::table('exams')->where('is_premium', true)->update(['audience' => 'premium']);
        \Illuminate\Support\Facades\DB::table('exams')->where('is_premium', false)->update(['audience' => 'public']);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // No strict reverse needed, the drop column in the previous migrations will handle it.
    }
};
