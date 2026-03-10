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
       Schema::create('telegram_campaigns', function (Blueprint $table) {
    $table->id();
    $table->foreignId('admin_id')->constrained('users')->cascadeOnDelete();
    $table->foreignId('category_id')->constrained('exam_categories')->cascadeOnDelete();
    $table->foreignId('topic_id')->nullable()->constrained('topics')->nullOnDelete();
    $table->integer('number_of_questions');
    $table->text('message_text');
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
        Schema::dropIfExists('telegram_campaigns');
    }
};
