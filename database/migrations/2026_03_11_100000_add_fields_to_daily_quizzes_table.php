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
        Schema::table('daily_quizzes', function (Blueprint $table) {
            $table->integer('total_time')->nullable()->after('number_of_questions'); // Time limit in minutes
            $table->enum('source_type', ['exam', 'topic', 'new_question'])->nullable()->after('total_time');
            $table->unsignedBigInteger('source_id')->nullable()->after('source_type');
            $table->boolean('is_published')->default(false)->after('source_id');
            $table->boolean('send_telegram')->default(false)->after('is_published');
            $table->timestamp('telegram_sent_at')->nullable()->after('send_telegram');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('daily_quizzes', function (Blueprint $table) {
            $table->dropColumn([
                'total_time',
                'source_type',
                'source_id',
                'is_published',
                'send_telegram',
                'telegram_sent_at',
            ]);
        });
    }
};
