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
        Schema::table('scholarships', function (Blueprint $table) {
            $table->text('requirements')->nullable();
            $table->text('benefits')->nullable();
            $table->decimal('amount', 12, 2)->nullable();
            $table->string('currency', 10)->default('USD')->nullable();
            $table->string('status', 20)->default('active')->nullable();
            $table->integer('max_applicants')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('contact_phone')->nullable();
            $table->string('education_level', 50)->nullable();
            $table->boolean('is_fully_funded')->default(false);
            $table->string('image')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('scholarships', function (Blueprint $table) {
            $table->dropColumn([
                'requirements',
                'benefits',
                'amount',
                'currency',
                'status',
                'max_applicants',
                'contact_email',
                'contact_phone',
                'education_level',
                'is_fully_funded',
                'image',
            ]);
        });
    }
};
