<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('telegram_daily_challenge_answers', function (Blueprint $table) {
            $table->id();

            $table->foreignId('telegram_daily_post_question_id');

            $table->foreign(
                'telegram_daily_post_question_id',
                'tg_challenge_post_question_fk'
            )->references('id')
                ->on('telegram_daily_post_questions')
                ->cascadeOnDelete();

            $table->foreignId('question_id')
                ->constrained('questions')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->unsignedBigInteger('telegram_user_id')->nullable();
            $table->unsignedBigInteger('selected_option_id')->nullable();
            $table->boolean('is_correct')->nullable();
            $table->string('status', 16)->default('accepted');
            $table->timestamp('answered_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->string('client_request_id', 64)->nullable();
            $table->string('source', 32)->default('telegram');
            $table->boolean('counts_for_mastery')->default(false);
            $table->timestamps();

            $table->unique(
                ['telegram_daily_post_question_id', 'user_id'],
                'tg_challenge_first_answer_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('telegram_daily_challenge_answers');
    }
};
