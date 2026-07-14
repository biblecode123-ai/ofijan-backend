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
        // Use raw SQL to avoid Doctrine DBAL enum type issues
        \DB::statement("ALTER TABLE questions MODIFY COLUMN question_image LONGTEXT NULL");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Use raw SQL to avoid Doctrine DBAL enum type issues
        \DB::statement("ALTER TABLE questions MODIFY COLUMN question_image VARCHAR(255) NULL");
    }
};
